<?php

namespace App\Services;

use App\Models\PackageWorkflowInstance;
use App\Models\PackageStepInstance;
use App\Models\WorkflowApproval;
use App\Models\WorkflowDefinition;
use App\Models\WorkflowStepDefinition;
use App\Models\ProcurementPackage;
use App\Models\Notification;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class WorkflowService
{
    public function getWorkflowDefinitions(int $procurementMethodId = null)
    {
        $query = WorkflowDefinition::with('steps')->where('is_active', true);

        if ($procurementMethodId) {
            $query->where('procurement_method_id', $procurementMethodId);
        }

        return $query->orderBy('name')->get();
    }

    public function processStep(
        PackageStepInstance $stepInstance,
        string $action,
        ?string $comments = null
    ): PackageStepInstance {
        return DB::transaction(function () use ($stepInstance, $action, $comments) {
            if (!in_array($action, ['approve', 'reject', 'skip'])) {
                throw new Exception('Aksi tidak valid.');
            }

            if ($stepInstance->status === 'completed') {
                throw new Exception('Langkah ini sudah selesai diproses.');
            }

            $workflowInstance = $stepInstance->workflowInstance;
            $stepDef = $stepInstance->stepDefinition;

            if ($action === 'skip' && !$stepDef->is_skippable) {
                throw new Exception('Langkah ini tidak dapat dilewati.');
            }

            WorkflowApproval::create([
                'package_workflow_instance_id' => $workflowInstance->id,
                'package_step_instance_id' => $stepInstance->id,
                'approver_id' => Auth::id(),
                'action' => $action,
                'status' => $action === 'approve' ? 'approved' : ($action === 'reject' ? 'rejected' : 'skipped'),
                'comments' => $comments,
                'approved_at' => now(),
            ]);

            $stepInstance->update([
                'status' => $action === 'approve' ? 'completed' : ($action === 'reject' ? 'rejected' : 'skipped'),
                'completed_at' => now(),
            ]);

            if ($action === 'reject') {
                $workflowInstance->update(['status' => 'rejected']);
                $this->notifyRejection($workflowInstance);
            } elseif ($action === 'approve') {
                $this->advanceWorkflow($workflowInstance);
            }

            $this->logActivity("step_{$action}", $stepInstance);

            return $stepInstance->fresh();
        });
    }

    public function updateProgress(PackageWorkflowInstance $instance): void
    {
        $totalSteps = $instance->stepInstances()->count();
        $completedSteps = $instance->stepInstances()
            ->whereIn('status', ['completed', 'skipped'])
            ->count();

        $progress = $totalSteps > 0 ? round(($completedSteps / $totalSteps) * 100) : 0;

        $instance->update(['progress' => $progress]);
    }

    public function getPendingSteps(int $userId)
    {
        return PackageStepInstance::with([
            'workflowInstance.procurementPackage',
            'stepDefinition',
        ])
            ->where('assigned_to', $userId)
            ->where('status', 'pending')
            ->orderBy('due_date')
            ->get();
    }

    public function assignStep(PackageStepInstance $stepInstance, int $userId): PackageStepInstance
    {
        $stepInstance->update(['assigned_to' => $userId]);

        Notification::create([
            'user_id' => $userId,
            'type' => 'step_assignment',
            'title' => 'Penugasan Langkah Workflow',
            'message' => "Anda ditugaskan untuk langkah: {$stepInstance->name}",
            'action_url' => "/workflow-instances/{$stepInstance->package_workflow_instance_id}",
        ]);

        return $stepInstance->fresh();
    }

    public function getWorkflowHistory(PackageWorkflowInstance $instance): array
    {
        return WorkflowApproval::with(['approver', 'stepInstance.stepDefinition'])
            ->where('package_workflow_instance_id', $instance->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->toArray();
    }

    private function advanceWorkflow(PackageWorkflowInstance $instance): void
    {
        $this->updateProgress($instance);

        $instance->refresh();

        if ($instance->progress >= 100) {
            $instance->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            $instance->procurementPackage->update([
                'status' => 'completed',
                'workflow_progress' => 100,
            ]);

            $this->notifyCompletion($instance);
        } else {
            $this->activateNextStep($instance);
        }
    }

    private function activateNextStep(PackageWorkflowInstance $instance): void
    {
        $lastCompleted = $instance->stepInstances()
            ->where('status', 'completed')
            ->orderByDesc('sequence')
            ->first();

        if (!$lastCompleted) {
            return;
        }

        $nextStep = $instance->stepInstances()
            ->where('sequence', '>', $lastCompleted->sequence)
            ->where('status', 'pending')
            ->orderBy('sequence')
            ->first();

        if ($nextStep) {
            $nextStep->update(['status' => 'in_progress']);

            if ($nextStep->assigned_to) {
                Notification::create([
                    'user_id' => $nextStep->assigned_to,
                    'type' => 'step_ready',
                    'title' => 'Langkah Workflow Siap Diproses',
                    'message' => "Langkah \"{$nextStep->name}\" siap diproses.",
                    'action_url' => "/workflow-instances/{$instance->id}",
                ]);
            }
        }
    }

    private function notifyRejection(PackageWorkflowInstance $instance): void
    {
        $package = $instance->procurementPackage;

        Notification::create([
            'user_id' => $package->created_by,
            'type' => 'workflow_rejected',
            'title' => 'Workflow Ditolak',
            'message' => "Workflow paket \"{$package->name}\" telah ditolak.",
            'action_url' => "/procurement-packages/{$package->id}",
        ]);
    }

    private function notifyCompletion(PackageWorkflowInstance $instance): void
    {
        $package = $instance->procurementPackage;

        Notification::create([
            'user_id' => $package->created_by,
            'type' => 'workflow_completed',
            'title' => 'Workflow Selesai',
            'message' => "Workflow paket \"{$package->name}\" telah selesai.",
            'action_url' => "/procurement-packages/{$package->id}",
        ]);
    }

    private function logActivity(string $action, PackageStepInstance $stepInstance): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => PackageStepInstance::class,
            'model_id' => $stepInstance->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
