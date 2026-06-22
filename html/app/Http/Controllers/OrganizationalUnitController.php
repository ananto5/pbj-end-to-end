<?php

namespace App\Http\Controllers;

use App\Models\OrganizationalUnit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OrganizationalUnitController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = OrganizationalUnit::with('parent');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('short_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('level')) {
            $query->where('level', $request->input('level'));
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->boolean('tree')) {
            $units = OrganizationalUnit::with('children.children')
                ->whereNull('parent_id')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $units,
            ]);
        }

        $perPage = $request->input('per_page', 15);
        $units = $query->orderBy('level')->orderBy('name')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $units,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:organizational_units,code',
            'name' => 'required|string|max:255',
            'short_name' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'parent_id' => 'nullable|exists:organizational_units,id',
            'level' => 'required|integer|min:0',
        ]);

        $unit = OrganizationalUnit::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Unit organisasi berhasil ditambahkan.',
            'data' => $unit->load('parent'),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $unit = OrganizationalUnit::with([
            'parent',
            'children',
            'officials',
            'procurementPackages',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $unit,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $unit = OrganizationalUnit::findOrFail($id);

        $validated = $request->validate([
            'code' => 'sometimes|required|string|unique:organizational_units,code,' . $id,
            'name' => 'sometimes|required|string|max:255',
            'short_name' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'parent_id' => 'nullable|exists:organizational_units,id',
            'level' => 'sometimes|required|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        $unit->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Unit organisasi berhasil diperbarui.',
            'data' => $unit->fresh('parent', 'children'),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $unit = OrganizationalUnit::findOrFail($id);

        if ($unit->children()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Unit tidak dapat dihapus karena memiliki sub-unit.',
            ], 422);
        }

        if ($unit->officials()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Unit tidak dapat dihapus karena masih memiliki pejabat.',
            ], 422);
        }

        $unit->delete();

        return response()->json([
            'success' => true,
            'message' => 'Unit organisasi berhasil dihapus.',
        ]);
    }
}
