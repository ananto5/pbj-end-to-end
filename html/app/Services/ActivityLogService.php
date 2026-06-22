<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ActivityLogService
{
    public function list(array $filters = [], int $perPage = 25)
    {
        $query = ActivityLog::with(['user', 'subject']);

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (!empty($filters['model_type'])) {
            $query->where('model_type', $filters['model_type']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function log(
        string $action,
        string $modelType,
        int $modelId,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function getModelHistory(string $modelType, int $modelId, int $perPage = 20)
    {
        return ActivityLog::with('user')
            ->where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getUserActivity(int $userId, int $perPage = 20)
    {
        return ActivityLog::with('subject')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getRecentActivity(int $limit = 10)
    {
        return ActivityLog::with(['user', 'subject'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getStatistics(string $period = 'daily'): array
    {
        $query = ActivityLog::query();

        $dateRange = $this->getDateRange($period);
        $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);

        return [
            'total_activities' => $query->count(),
            'by_action' => (clone $query)->groupBy('action')->selectRaw('action, count(*) as total')->pluck('total', 'action')->toArray(),
            'by_user' => (clone $query)->groupBy('user_id')->selectRaw('user_id, count(*) as total')->pluck('total', 'user_id')->toArray(),
            'period' => $period,
            'start_date' => $dateRange['start']->toDateString(),
            'end_date' => $dateRange['end']->toDateString(),
        ];
    }

    public function deleteOlderThan(int $days): int
    {
        return ActivityLog::where('created_at', '<', now()->subDays($days))->delete();
    }

    public function getSubjectDisplayName(ActivityLog $log): string
    {
        if (!$log->subject) {
            return 'Deleted Item';
        }

        $className = class_basename($log->model_type);

        return match ($className) {
            'ProcurementPackage' => $log->subject->name ?? "Package #{$log->model_id}",
            'Vendor' => $log->subject->company_name ?? "Vendor #{$log->model_id}",
            'PackageWorkflowInstance' => "Workflow Instance #{$log->model_id}",
            default => "{$className} #{$log->model_id}",
        };
    }

    private function getDateRange(string $period): array
    {
        $now = Carbon::now();

        return match ($period) {
            'daily' => [
                'start' => $now->copy()->startOfDay(),
                'end' => $now->copy()->endOfDay(),
            ],
            'weekly' => [
                'start' => $now->copy()->startOfWeek(),
                'end' => $now->copy()->endOfWeek(),
            ],
            'monthly' => [
                'start' => $now->copy()->startOfMonth(),
                'end' => $now->copy()->endOfMonth(),
            ],
            'yearly' => [
                'start' => $now->copy()->startOfYear(),
                'end' => $now->copy()->endOfYear(),
            ],
            default => [
                'start' => $now->copy()->startOfDay(),
                'end' => $now->copy()->endOfDay(),
            ],
        };
    }
}
