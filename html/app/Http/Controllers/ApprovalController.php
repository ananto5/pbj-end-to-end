<?php

namespace App\Http\Controllers;

use App\Models\PackageWorkflowInstance;
use App\Models\PackageStepInstance;
use App\Models\WorkflowApproval;
use App\Models\ProcurementPackage;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();

        $query = PackageStepInstance::with([
            'workflowInstance.procurementPackage',
            'stepDefinition',
            'assignee',
        ])->where('assigned_to', $user->id)
          ->where('status', 'pending');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('workflowInstance.procurementPackage', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        $perPage = $request->input('per_page', 15);
        $tasks = $query->orderBy('due_date')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $tasks,
        ]);
    }

    public function approve(Request $request, int $stepInstanceId): JsonResponse
    {
        $stepInstance = PackageStepInstance::findOrFail($stepInstanceId);

        if ($stepInstance->assigned_to !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menyetujui langkah ini.',
            ], 403);
        }

        if ($stepInstance->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Langkah ini sudah diproses.',
            ], 422);
        }

        $validated = $request->validate([
            'comments' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($stepInstance, $validated) {
            $stepInstance->update([
                'status' => 'approved',
                'completed_at' => now(),
            ]);

            WorkflowApproval::create([
                'package_workflow_instance_id' => $stepInstance->package_workflow_instance_id,
                'package_step_instance_id' => $stepInstance->id,
                'approver_id' => Auth::id(),
                'action' => 'approve',
                'status' => 'approved',
                'comments' => $validated['comments'] ?? null,
                'approved_at' => now(),
            ]);

            $workflowInstance = $stepInstance->workflowInstance;
            $this->updateWorkflowProgress($workflowInstance);
        });

        return response()->json([
            'success' => true,
            'message' => 'Langkah berhasil disetujui.',
            'data' => $stepInstance->fresh(),
        ]);
    }

    public function reject(Request $request, int $stepInstanceId): JsonResponse
    {
        $stepInstance = PackageStepInstance::findOrFail($stepInstanceId);

        if ($stepInstance->assigned_to !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menolak langkah ini.',
            ], 403);
        }

        if ($stepInstance->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Langkah ini sudah diproses.',
            ], 422);
        }

        $validated = $request->validate([
            'comments' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($stepInstance, $validated) {
            $stepInstance->update([
                'status' => 'rejected',
                'completed_at' => now(),
            ]);

            WorkflowApproval::create([
                'package_workflow_instance_id' => $stepInstance->package_workflow_instance_id,
                'package_step_instance_id' => $stepInstance->id,
                'approver_id' => Auth::id(),
                'action' => 'reject',
                'status' => 'rejected',
                'comments' => $validated['comments'],
                'approved_at' => now(),
            ]);

            $stepInstance->workflowInstance->update(['status' => 'rejected']);
        });

        return response()->json([
            'success' => true,
            'message' => 'Langkah berhasil ditolak.',
            'data' => $stepInstance->fresh(),
        ]);
    }

    public function history(int $packageId): JsonResponse
    {
        $package = ProcurementPackage::findOrFail($packageId);

        $approvals = WorkflowApproval::with([
            'stepInstance.stepDefinition',
            'approver',
        ])->whereHas('workflowInstance', function ($q) use ($packageId) {
            $q->where('procurement_package_id', $packageId);
        })->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $approvals,
        ]);
    }

    private function updateWorkflowProgress($workflowInstance): void
    {
        $totalSteps = $workflowInstance->stepInstances()->count();
        $completedSteps = $workflowInstance->stepInstances()
            ->whereIn('status', ['approved', 'rejected'])
            ->count();

        $progress = $totalSteps > 0 ? round(($completedSteps / $totalSteps) * 100) : 0;

        $workflowInstance->update([
            'progress' => $progress,
            'status' => $progress === 100 ? 'completed' : 'in_progress',
            'completed_at' => $progress === 100 ? now() : null,
        ]);
    }
}
