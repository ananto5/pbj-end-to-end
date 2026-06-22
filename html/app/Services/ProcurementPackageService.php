<?php

namespace App\Services;

use App\Models\ProcurementPackage;
use App\Models\PackageItem;
use App\Models\PackageVendor;
use App\Models\PackageWorkflowInstance;
use App\Models\WorkflowDefinition;
use App\Models\WorkflowStepDefinition;
use App\Models\PackageStepInstance;
use App\Models\WorkflowApproval;
use App\Models\PackageDocument;
use App\Models\Notification;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class ProcurementPackageService
{
    public function list(array $filters = [], int $perPage = 15)
    {
        $query = ProcurementPackage::with([
            'procurementCategory',
            'procurementMethod',
            'organizationalUnit',
            'ppkOfficial',
            'pejabatPengadaanOfficial',
            'workflowDefinition',
            'creator',
        ]);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['fiscal_year'])) {
            $query->where('fiscal_year', $filters['fiscal_year']);
        }

        if (!empty($filters['organizational_unit_id'])) {
            $query->where('organizational_unit_id', $filters['organizational_unit_id']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function create(array $data): ProcurementPackage
    {
        return DB::transaction(function () use ($data) {
            $data['created_by'] = Auth::id();
            $data['status'] = $data['status'] ?? 'draft';
            $data['workflow_progress'] = 0;

            $package = ProcurementPackage::create($data);

            if (!empty($data['items'])) {
                foreach ($data['items'] as $item) {
                    $item['total_price'] = $item['quantity'] * $item['unit_price'];
                    $package->packageItems()->create($item);
                }
            }

            $this->logActivity('created', $package, null, $data);

            return $package->load(['packageItems', 'procurementCategory', 'procurementMethod']);
        });
    }

    public function update(ProcurementPackage $package, array $data): ProcurementPackage
    {
        return DB::transaction(function () use ($package, $data) {
            $oldValues = $package->toArray();
            $data['updated_by'] = Auth::id();

            $package->update($data);

            if (isset($data['items'])) {
                $package->packageItems()->delete();
                foreach ($data['items'] as $item) {
                    $item['total_price'] = $item['quantity'] * $item['unit_price'];
                    $package->packageItems()->create($item);
                }
            }

            $this->logActivity('updated', $package, $oldValues, $package->toArray());

            return $package->fresh(['packageItems', 'procurementCategory', 'procurementMethod']);
        });
    }

    public function submitForApproval(ProcurementPackage $package): ProcurementPackage
    {
        if ($package->status !== 'draft') {
            throw new Exception('Hanya paket dengan status draft yang dapat diajukan untuk persetujuan.');
        }

        $package->update([
            'status' => 'waiting_approval',
            'updated_by' => Auth::id(),
        ]);

        $this->notifyApprovers($package);

        $this->logActivity('submitted_for_approval', $package);

        return $package->fresh();
    }

    public function startWorkflow(ProcurementPackage $package, int $workflowDefinitionId): PackageWorkflowInstance
    {
        return DB::transaction(function () use ($package, $workflowDefinitionId) {
            $workflowDef = WorkflowDefinition::with('steps')->findOrFail($workflowDefinitionId);

            $instance = PackageWorkflowInstance::create([
                'procurement_package_id' => $package->id,
                'workflow_definition_id' => $workflowDefinitionId,
                'status' => 'in_progress',
                'progress' => 0,
                'started_at' => now(),
            ]);

            foreach ($workflowDef->steps as $stepDef) {
                PackageStepInstance::create([
                    'package_workflow_instance_id' => $instance->id,
                    'workflow_step_definition_id' => $stepDef->id,
                    'name' => $stepDef->name,
                    'sequence' => $stepDef->sequence,
                    'status' => 'pending',
                    'checklist_completed' => [],
                ]);
            }

            $package->update([
                'workflow_definition_id' => $workflowDefinitionId,
                'status' => 'in_progress',
            ]);

            return $instance->load('stepInstances.stepDefinition');
        });
    }

    public function delete(ProcurementPackage $package): void
    {
        DB::transaction(function () use ($package) {
            $this->logActivity('deleted', $package);
            $package->delete();
        });
    }

    public function getSummary(int $fiscalYear = null): array
    {
        $query = ProcurementPackage::query();

        if ($fiscalYear) {
            $query->where('fiscal_year', $fiscalYear);
        }

        return [
            'total_packages' => $query->count(),
            'draft' => (clone $query)->where('status', 'draft')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
            'total_estimated_amount' => (clone $query)->sum('estimated_amount'),
            'total_contract_amount' => (clone $query)->sum('contract_amount'),
        ];
    }

    private function notifyApprovers(ProcurementPackage $package): void
    {
        $approvers = \App\Models\User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['ppk', 'pejabat_pengadaan', 'approver']);
        })->get();

        foreach ($approvers as $approver) {
            Notification::create([
                'user_id' => $approver->id,
                'type' => 'approval_request',
                'title' => 'Permintaan Persetujuan Paket',
                'message' => "Paket \"{$package->name}\" menunggu persetujuan Anda.",
                'action_url' => "/procurement-packages/{$package->id}",
            ]);
        }
    }

    private function logActivity(string $action, ProcurementPackage $package, ?array $oldValues = null, ?array $newValues = null): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => ProcurementPackage::class,
            'model_id' => $package->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
