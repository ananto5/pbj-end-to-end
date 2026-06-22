<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Vendor::withCount(['packageVendors', 'evaluations']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                  ->orWhere('trade_name', 'like', "%{$search}%")
                  ->orWhere('npwp', 'like', "%{$search}%");
            });
        }

        if ($request->filled('vendor_type')) {
            $query->where('vendor_type', $request->input('vendor_type'));
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->filled('is_blacklisted')) {
            $query->where('is_blacklisted', $request->boolean('is_blacklisted'));
        }

        $perPage = $request->input('per_page', 15);
        $vendors = $query->orderBy('company_name')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $vendors,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'trade_name' => 'nullable|string|max:255',
            'npwp' => 'nullable|string|unique:vendors,npwp',
            'nib' => 'nullable|string|unique:vendors,nib',
            'siup_number' => 'nullable|string',
            'nib_number' => 'nullable|string',
            'vendor_type' => 'nullable|string|in:goods,services,consulting,construction,mixed',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'bank_name' => 'nullable|string|max:100',
            'bank_branch' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:50',
            'account_name' => 'nullable|string|max:255',
            'business_fields' => 'nullable|array',
            'classification' => 'nullable|string|max:50',
        ]);

        $vendor = Vendor::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Vendor berhasil ditambahkan.',
            'data' => $vendor,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $vendor = Vendor::with([
            'packageVendors.procurementPackage',
            'vendorDocuments.documentType',
            'evaluations.procurementPackage',
            'evaluations.evaluator',
        ])->withCount('evaluations')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $vendor,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $vendor = Vendor::findOrFail($id);

        $validated = $request->validate([
            'company_name' => 'sometimes|required|string|max:255',
            'trade_name' => 'nullable|string|max:255',
            'npwp' => 'nullable|string|unique:vendors,npwp,' . $id,
            'nib' => 'nullable|string|unique:vendors,nib,' . $id,
            'siup_number' => 'nullable|string',
            'nib_number' => 'nullable|string',
            'vendor_type' => 'nullable|string|in:goods,services,consulting,construction,mixed',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
            'bank_name' => 'nullable|string|max:100',
            'bank_branch' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:50',
            'account_name' => 'nullable|string|max:255',
            'business_fields' => 'nullable|array',
            'classification' => 'nullable|string|max:50',
            'is_active' => 'sometimes|boolean',
        ]);

        $vendor->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data vendor berhasil diperbarui.',
            'data' => $vendor->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $vendor = Vendor::findOrFail($id);

        if ($vendor->packageVendors()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor tidak dapat dihapus karena terhubung dengan paket pengadaan.',
            ], 422);
        }

        $vendor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vendor berhasil dihapus.',
        ]);
    }

    public function toggleBlacklist(int $id): JsonResponse
    {
        $vendor = Vendor::findOrFail($id);

        $vendor->update([
            'is_blacklisted' => !$vendor->is_blacklisted,
            'blacklist_reason' => !$vendor->is_blacklisted ? 'Di-blacklist oleh sistem' : null,
            'blacklist_date' => !$vendor->is_blacklisted ? now() : null,
        ]);

        $status = $vendor->is_blacklisted ? 'di-blacklist' : 'dikeluarkan dari blacklist';

        return response()->json([
            'success' => true,
            'message' => "Vendor berhasil {$status}.",
            'data' => $vendor->fresh(),
        ]);
    }
}
