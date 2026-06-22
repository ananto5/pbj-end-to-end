<?php

namespace App\Http\Controllers;

use App\Models\Official;
use App\Models\OrganizationalUnit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OfficialController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Official::with('organizationalUnit');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('employee_id', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($request->filled('organizational_unit_id')) {
            $query->where('organizational_unit_id', $request->input('organizational_unit_id'));
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $perPage = $request->input('per_page', 15);
        $officials = $query->orderBy('name')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $officials,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|string|unique:officials,employee_id',
            'name' => 'required|string|max:255',
            'position' => 'nullable|string|max:255',
            'rank' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'organizational_unit_id' => 'required|exists:organizational_units,id',
        ]);

        $validated['is_active'] = true;

        $official = Official::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pejabat berhasil ditambahkan.',
            'data' => $official->load('organizationalUnit'),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $official = Official::with([
            'organizationalUnit',
            'procurementPackagesAsPpk',
            'procurementPackagesAsPejabatPengadaan',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $official,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $official = Official::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'position' => 'nullable|string|max:255',
            'rank' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'organizational_unit_id' => 'sometimes|required|exists:organizational_units,id',
            'is_active' => 'sometimes|boolean',
        ]);

        $official->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data pejabat berhasil diperbarui.',
            'data' => $official->fresh('organizationalUnit'),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $official = Official::findOrFail($id);

        if ($official->procurementPackagesAsPpk()->exists() || $official->procurementPackagesAsPejabatPengadaan()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Pejabat tidak dapat dihapus karena terhubung dengan paket pengadaan.',
            ], 422);
        }

        $official->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pejabat berhasil dihapus.',
        ]);
    }
}
