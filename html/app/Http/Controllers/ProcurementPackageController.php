<?php

namespace App\Http\Controllers;

use App\Models\ProcurementPackage;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProcurementPackageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = ProcurementPackage::with([
            'procurementCategory',
            'procurementMethod',
            'organizationalUnit',
            'ppkOfficial',
            'pejabatPengadaanOfficial',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('fiscal_year')) {
            $query->where('fiscal_year', $request->input('fiscal_year'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        $perPage = $request->input('per_page', 15);
        $packages = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $packages,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kode' => 'required|string|unique:procurement_packages,kode',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'procurement_category_id' => 'required|exists:procurement_categories,id',
            'procurement_method_id' => 'required|exists:procurement_methods,id',
            'organizational_unit_id' => 'required|exists:organizational_units,id',
            'ppk_official_id' => 'required|exists:officials,id',
            'pejabat_pengadaan_official_id' => 'required|exists:officials,id',
            'pagu_amount' => 'required|numeric|min:0',
            'estimated_amount' => 'nullable|numeric|min:0',
            'fiscal_year' => 'required|integer',
            'planned_start_date' => 'nullable|date',
            'planned_end_date' => 'nullable|date|after_or_equal:planned_start_date',
            'workflow_definition_id' => 'nullable|exists:workflow_definitions,id',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['status'] = 'draft';

        $package = DB::transaction(function () use ($validated) {
            $package = ProcurementPackage::create($validated);

            if (!empty($validated['workflow_definition_id'])) {
                $package->workflowInstances()->create([
                    'workflow_definition_id' => $validated['workflow_definition_id'],
                    'status' => 'pending',
                    'progress' => 0,
                ]);
            }

            return $package;
        });

        return response()->json([
            'success' => true,
            'message' => 'Paket pengadaan berhasil dibuat.',
            'data' => $package->load(['procurementCategory', 'procurementMethod', 'organizationalUnit']),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $package = ProcurementPackage::with([
            'procurementCategory',
            'procurementMethod',
            'organizationalUnit',
            'ppkOfficial',
            'pejabatPengadaanOfficial',
            'workflowDefinition',
            'packageItems',
            'packageVendors.vendor',
            'documents.documentType',
            'workflowInstances.stepInstances.stepDefinition',
            'creator',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $package,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $package = ProcurementPackage::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'procurement_category_id' => 'sometimes|required|exists:procurement_categories,id',
            'procurement_method_id' => 'sometimes|required|exists:procurement_methods,id',
            'organizational_unit_id' => 'sometimes|required|exists:organizational_units,id',
            'ppk_official_id' => 'sometimes|required|exists:officials,id',
            'pejabat_pengadaan_official_id' => 'sometimes|required|exists:officials,id',
            'pagu_amount' => 'sometimes|required|numeric|min:0',
            'estimated_amount' => 'nullable|numeric|min:0',
            'contract_amount' => 'nullable|numeric|min:0',
            'status' => 'sometimes|required|string|in:draft,approved,active,completed,cancelled',
            'compliance_status' => 'nullable|string',
            'compliance_notes' => 'nullable|string',
            'fiscal_year' => 'sometimes|required|integer',
            'planned_start_date' => 'nullable|date',
            'planned_end_date' => 'nullable|date',
            'actual_start_date' => 'nullable|date',
            'actual_end_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();
        $package->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Paket pengadaan berhasil diperbarui.',
            'data' => $package->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $package = ProcurementPackage::findOrFail($id);

        if ($package->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya paket dengan status draft yang dapat dihapus.',
            ], 422);
        }

        $package->delete();

        return response()->json([
            'success' => true,
            'message' => 'Paket pengadaan berhasil dihapus.',
        ]);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $package = ProcurementPackage::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string|in:draft,approved,active,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $package->update([
            'status' => $validated['status'],
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status paket berhasil diperbarui.',
            'data' => $package->fresh(),
        ]);
    }
}
