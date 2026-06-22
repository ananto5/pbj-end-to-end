<?php

namespace App\Services;

use App\Models\Vendor;
use App\Models\VendorDocument;
use App\Models\VendorEvaluation;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class VendorService
{
    public function list(array $filters = [], int $perPage = 15)
    {
        $query = Vendor::with(['vendorDocuments', 'evaluations']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('trade_name', 'like', "%{$search}%")
                  ->orWhere('npwp', 'like', "%{$search}%");
            });
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['is_blacklisted'])) {
            $query->where('is_blacklisted', $filters['is_blacklisted']);
        }

        if (!empty($filters['classification'])) {
            $query->where('classification', $filters['classification']);
        }

        return $query->orderBy('company_name')->paginate($perPage);
    }

    public function create(array $data): Vendor
    {
        return DB::transaction(function () use ($data) {
            $vendor = Vendor::create($data);

            $this->logActivity('created', $vendor, null, $data);

            return $vendor;
        });
    }

    public function update(Vendor $vendor, array $data): Vendor
    {
        return DB::transaction(function () use ($vendor, $data) {
            $oldValues = $vendor->toArray();
            $vendor->update($data);

            $this->logActivity('updated', $vendor, $oldValues, $vendor->toArray());

            return $vendor->fresh();
        });
    }

    public function blacklist(Vendor $vendor, string $reason): Vendor
    {
        $vendor->update([
            'is_blacklisted' => true,
            'blacklist_reason' => $reason,
            'blacklist_date' => now(),
            'is_active' => false,
        ]);

        $this->logActivity('blacklisted', $vendor, ['is_blacklisted' => false], ['is_blacklisted' => true]);

        return $vendor->fresh();
    }

    public function removeFromBlacklist(Vendor $vendor): Vendor
    {
        $vendor->update([
            'is_blacklisted' => false,
            'blacklist_reason' => null,
            'blacklist_date' => null,
            'is_active' => true,
        ]);

        $this->logActivity('unblacklisted', $vendor);

        return $vendor->fresh();
    }

    public function uploadDocument(Vendor $vendor, array $data): VendorDocument
    {
        return DB::transaction(function () use ($vendor, $data) {
            $document = $vendor->vendorDocuments()->create($data);

            $this->logActivity('document_uploaded', $vendor, null, ['document_id' => $document->id]);

            return $document;
        });
    }

    public function evaluate(Vendor $vendor, array $data): VendorEvaluation
    {
        return DB::transaction(function () use ($vendor, $data) {
            $data['evaluator_id'] = Auth::id();

            $totalScore = ($data['quality_score'] + $data['delivery_score'] + $data['service_score'] + $data['price_score']) / 4;
            $data['total_score'] = round($totalScore, 2);
            $data['rating'] = $this->determineRating($totalScore);

            $evaluation = $vendor->evaluations()->create($data);

            $this->logActivity('vendor_evaluated', $vendor, null, ['evaluation_id' => $evaluation->id]);

            return $evaluation;
        });
    }

    public function getEvaluationSummary(Vendor $vendor): array
    {
        $evaluations = $vendor->evaluations;

        if ($evaluations->isEmpty()) {
            return [
                'average_total_score' => 0,
                'average_quality_score' => 0,
                'average_delivery_score' => 0,
                'average_service_score' => 0,
                'average_price_score' => 0,
                'total_evaluations' => 0,
                'latest_rating' => null,
            ];
        }

        return [
            'average_total_score' => round($evaluations->avg('total_score'), 2),
            'average_quality_score' => round($evaluations->avg('quality_score'), 2),
            'average_delivery_score' => round($evaluations->avg('delivery_score'), 2),
            'average_service_score' => round($evaluations->avg('service_score'), 2),
            'average_price_score' => round($evaluations->avg('price_score'), 2),
            'total_evaluations' => $evaluations->count(),
            'latest_rating' => $evaluations->latest('evaluation_date')->first()?->rating,
        ];
    }

    public function delete(Vendor $vendor): void
    {
        DB::transaction(function () use ($vendor) {
            $this->logActivity('deleted', $vendor);
            $vendor->delete();
        });
    }

    private function determineRating(float $score): string
    {
        return match (true) {
            $score >= 90 => 'excellent',
            $score >= 75 => 'good',
            $score >= 60 => 'fair',
            default => 'poor',
        };
    }

    private function logActivity(string $action, Vendor $vendor, ?array $oldValues = null, ?array $newValues = null): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => Vendor::class,
            'model_id' => $vendor->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
