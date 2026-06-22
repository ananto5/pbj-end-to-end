<?php

namespace App\Http\Controllers;

use App\Models\VendorEvaluation;
use App\Models\Vendor;
use App\Models\ProcurementPackage;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class VendorEvaluationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = VendorEvaluation::with([
            'vendor',
            'procurementPackage',
            'evaluator',
        ]);

        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->input('vendor_id'));
        }

        if ($request->filled('procurement_package_id')) {
            $query->where('procurement_package_id', $request->input('procurement_package_id'));
        }

        $perPage = $request->input('per_page', 15);
        $evaluations = $query->orderBy('evaluation_date', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $evaluations,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'procurement_package_id' => 'required|exists:procurement_packages,id',
            'quality_score' => 'required|numeric|min:0|max:100',
            'delivery_score' => 'required|numeric|min:0|max:100',
            'service_score' => 'required|numeric|min:0|max:100',
            'price_score' => 'required|numeric|min:0|max:100',
            'comments' => 'nullable|string|max:1000',
            'evaluation_date' => 'nullable|date',
        ]);

        $totalScore = ($validated['quality_score'] + $validated['delivery_score'] + $validated['service_score'] + $validated['price_score']) / 4;

        $rating = match (true) {
            $totalScore >= 80 => 'excellent',
            $totalScore >= 60 => 'good',
            $totalScore >= 40 => 'fair',
            default => 'poor',
        };

        $evaluation = VendorEvaluation::create([
            'vendor_id' => $validated['vendor_id'],
            'procurement_package_id' => $validated['procurement_package_id'],
            'evaluator_id' => Auth::id(),
            'quality_score' => $validated['quality_score'],
            'delivery_score' => $validated['delivery_score'],
            'service_score' => $validated['service_score'],
            'price_score' => $validated['price_score'],
            'total_score' => round($totalScore, 2),
            'rating' => $rating,
            'comments' => $validated['comments'] ?? null,
            'evaluation_date' => $validated['evaluation_date'] ?? now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Evaluasi vendor berhasil disimpan.',
            'data' => $evaluation->load(['vendor', 'procurementPackage']),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $evaluation = VendorEvaluation::with([
            'vendor',
            'procurementPackage',
            'evaluator',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $evaluation,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $evaluation = VendorEvaluation::findOrFail($id);

        if ($evaluation->evaluator_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya evaluator yang dapat mengubah evaluasi.',
            ], 403);
        }

        $validated = $request->validate([
            'quality_score' => 'sometimes|required|numeric|min:0|max:100',
            'delivery_score' => 'sometimes|required|numeric|min:0|max:100',
            'service_score' => 'sometimes|required|numeric|min:0|max:100',
            'price_score' => 'sometimes|required|numeric|min:0|max:100',
            'comments' => 'nullable|string|max:1000',
        ]);

        $quality = $validated['quality_score'] ?? $evaluation->quality_score;
        $delivery = $validated['delivery_score'] ?? $evaluation->delivery_score;
        $service = $validated['service_score'] ?? $evaluation->service_score;
        $price = $validated['price_score'] ?? $evaluation->price_score;

        $totalScore = ($quality + $delivery + $service + $price) / 4;

        $rating = match (true) {
            $totalScore >= 80 => 'excellent',
            $totalScore >= 60 => 'good',
            $totalScore >= 40 => 'fair',
            default => 'poor',
        };

        $evaluation->update([
            'quality_score' => $quality,
            'delivery_score' => $delivery,
            'service_score' => $service,
            'price_score' => $price,
            'total_score' => round($totalScore, 2),
            'rating' => $rating,
            'comments' => $validated['comments'] ?? $evaluation->comments,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Evaluasi vendor berhasil diperbarui.',
            'data' => $evaluation->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $evaluation = VendorEvaluation::findOrFail($id);

        if ($evaluation->evaluator_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya evaluator yang dapat menghapus evaluasi.',
            ], 403);
        }

        $evaluation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Evaluasi vendor berhasil dihapus.',
        ]);
    }

    public function vendorSummary(int $vendorId): JsonResponse
    {
        $vendor = Vendor::withCount('evaluations')->findOrFail($vendorId);

        $evaluations = VendorEvaluation::where('vendor_id', $vendorId);

        $summary = [
            'vendor' => $vendor,
            'total_evaluations' => $evaluations->count(),
            'average_total_score' => round($evaluations->avg('total_score') ?? 0, 2),
            'average_quality_score' => round($evaluations->avg('quality_score') ?? 0, 2),
            'average_delivery_score' => round($evaluations->avg('delivery_score') ?? 0, 2),
            'average_service_score' => round($evaluations->avg('service_score') ?? 0, 2),
            'average_price_score' => round($evaluations->avg('price_score') ?? 0, 2),
            'latest_evaluation' => $evaluations->latest('evaluation_date')->first(),
        ];

        return response()->json([
            'success' => true,
            'data' => $summary,
        ]);
    }
}
