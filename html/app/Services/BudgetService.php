<?php

namespace App\Services;

use App\Models\ProcurementPackage;
use App\Models\PackageItem;
use App\Models\PackageVendor;
use App\Models\Vendor;
use App\Models\BudgetSource;
use App\Models\FiscalYearLog;
use App\Models\OrganizationalUnit;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BudgetService
{
    public function getBudgetSummary(?int $fiscalYear = null, ?int $organizationalUnitId = null): array
    {
        $fiscalYear = $fiscalYear ?? date('Y');

        $query = BudgetSource::where('fiscal_year', $fiscalYear)->where('is_active', true);

        if ($organizationalUnitId) {
            $query->whereHas('procurementPackages', function ($q) use ($organizationalUnitId) {
                $q->where('organizational_unit_id', $organizationalUnitId);
            });
        }

        $budgetSources = $query->get();

        return [
            'fiscal_year' => $fiscalYear,
            'total_budget' => $budgetSources->sum('total_amount'),
            'used_budget' => $budgetSources->sum('used_amount'),
            'remaining_budget' => $budgetSources->sum(fn($s) => $s->remainingAmount()),
            'budget_sources_count' => $budgetSources->count(),
            'utilization_percentage' => $budgetSources->sum('total_amount') > 0
                ? round(($budgetSources->sum('used_amount') / $budgetSources->sum('total_amount')) * 100, 2)
                : 0,
        ];
    }

    public function getPackageItemsSummary(int $packageId): array
    {
        $items = PackageItem::where('procurement_package_id', $packageId)->get();

        return [
            'total_items' => $items->count(),
            'total_amount' => $items->sum('total_price'),
            'total_negotiated' => $items->sum('negotiated_price'),
            'savings' => $items->sum('total_price') - $items->sum('negotiated_price'),
        ];
    }

    public function getVendorSelections(int $packageId): array
    {
        $selections = PackageVendor::with('vendor')
            ->where('procurement_package_id', $packageId)
            ->get();

        return [
            'total_vendors' => $selections->count(),
            'invited' => $selections->where('invitation_status', 'invited')->count(),
            'winner' => $selections->where('is_winner', true)->count(),
            'total_offered' => $selections->sum('offered_amount'),
            'total_negotiated' => $selections->sum('negotiated_amount'),
        ];
    }

    public function getFiscalYearOverview(int $fiscalYear): array
    {
        $packages = ProcurementPackage::where('fiscal_year', $fiscalYear)->get();

        $fiscalYearLog = FiscalYearLog::where('fiscal_year', $fiscalYear)
            ->with('organizationalUnit')
            ->get();

        return [
            'fiscal_year' => $fiscalYear,
            'total_packages' => $packages->count(),
            'total_estimated' => $packages->sum('estimated_amount'),
            'total_contract' => $packages->sum('contract_amount'),
            'by_status' => $packages->groupBy('status')->map(fn($g) => $g->count())->toArray(),
            'by_category' => $packages->groupBy('procurement_category_id')->map(fn($g) => [
                'count' => $g->count(),
                'total_amount' => $g->sum('estimated_amount'),
            ])->toArray(),
            'budget_logs' => $fiscalYearLog->toArray(),
        ];
    }

    public function getOrganizationalUnitBudget(int $organizationalUnitId, int $fiscalYear): array
    {
        $packages = ProcurementPackage::where('organizational_unit_id', $organizationalUnitId)
            ->where('fiscal_year', $fiscalYear)
            ->get();

        $fiscalYearLog = FiscalYearLog::where('organizational_unit_id', $organizationalUnitId)
            ->where('fiscal_year', $fiscalYear)
            ->first();

        return [
            'organizational_unit_id' => $organizationalUnitId,
            'fiscal_year' => $fiscalYear,
            'total_budget' => $fiscalYearLog?->total_budget ?? 0,
            'allocated_budget' => $fiscalYearLog?->allocated_budget ?? 0,
            'realized_budget' => $fiscalYearLog?->realized_budget ?? 0,
            'remaining_budget' => $fiscalYearLog?->remainingBudget() ?? 0,
            'utilization_percentage' => $fiscalYearLog?->utilizationPercentage() ?? 0,
            'packages_count' => $packages->count(),
            'total_contract_amount' => $packages->sum('contract_amount'),
        ];
    }

    public function updateBudgetUsage(int $packageId): void
    {
        DB::transaction(function () use ($packageId) {
            $package = ProcurementPackage::findOrFail($packageId);

            if ($package->status === 'completed' && $package->contract_amount) {
                $budgetSource = BudgetSource::where('fiscal_year', $package->fiscal_year)
                    ->where('is_active', true)
                    ->first();

                if ($budgetSource) {
                    $budgetSource->increment('used_amount', $package->contract_amount);
                }
            }
        });
    }

    public function getProcurementMethodBreakdown(int $fiscalYear): array
    {
        return ProcurementPackage::with('procurementMethod')
            ->where('fiscal_year', $fiscalYear)
            ->get()
            ->groupBy('procurement_method_id')
            ->map(fn($group) => [
                'method' => $group->first()->procurementMethod?->name ?? 'Unknown',
                'count' => $group->count(),
                'total_estimated' => $group->sum('estimated_amount'),
                'total_contract' => $group->sum('contract_amount'),
            ])
            ->values()
            ->toArray();
    }

    public function getComplianceReport(int $fiscalYear): array
    {
        $packages = ProcurementPackage::where('fiscal_year', $fiscalYear)->get();

        $total = $packages->count();
        $compliant = $packages->where('compliance_status', 'compliant')->count();
        $nonCompliant = $packages->where('compliance_status', 'non_compliant')->count();
        $pending = $packages->where('compliance_status', 'pending')->count();

        return [
            'fiscal_year' => $fiscalYear,
            'total_packages' => $total,
            'compliant' => $compliant,
            'non_compliant' => $nonCompliant,
            'pending' => $pending,
            'compliance_rate' => $total > 0 ? round(($compliant / $total) * 100, 2) : 0,
        ];
    }

    public function logActivity(string $action, $model, ?array $oldValues = null, ?array $newValues = null): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
