<?php

namespace App\Http\Controllers;

use App\Models\PackageDocument;
use App\Models\VendorDocument;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function indexPackageDocuments(Request $request, int $packageId): JsonResponse
    {
        $documents = PackageDocument::with(['documentType', 'uploader'])
            ->where('procurement_package_id', $packageId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $documents,
        ]);
    }

    public function storePackageDocument(Request $request, int $packageId): JsonResponse
    {
        $validated = $request->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'file' => 'required|file|max:10240',
            'notes' => 'nullable|string|max:500',
        ]);

        $file = $request->file('file');
        $path = $file->store("packages/{$packageId}/documents", 'public');

        $document = PackageDocument::create([
            'procurement_package_id' => $packageId,
            'document_type_id' => $validated['document_type_id'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_by' => Auth::id(),
            'status' => 'active',
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil diunggah.',
            'data' => $document->load('documentType'),
        ], 201);
    }

    public function downloadPackageDocument(int $documentId): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $document = PackageDocument::findOrFail($documentId);

        return response()->download(
            Storage::disk('public')->path($document->file_path),
            $document->file_name
        );
    }

    public function destroyPackageDocument(int $documentId): JsonResponse
    {
        $document = PackageDocument::findOrFail($documentId);

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil dihapus.',
        ]);
    }

    public function indexVendorDocuments(Request $request, int $vendorId): JsonResponse
    {
        $documents = VendorDocument::with(['documentType'])
            ->where('vendor_id', $vendorId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $documents,
        ]);
    }

    public function storeVendorDocument(Request $request, int $vendorId): JsonResponse
    {
        $validated = $request->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'file' => 'required|file|max:10240',
            'number' => 'nullable|string|max:100',
            'issued_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:issued_date',
            'notes' => 'nullable|string|max:500',
        ]);

        $file = $request->file('file');
        $path = $file->store("vendors/{$vendorId}/documents", 'public');

        $document = VendorDocument::create([
            'vendor_id' => $vendorId,
            'document_type_id' => $validated['document_type_id'],
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'number' => $validated['number'] ?? null,
            'issued_date' => $validated['issued_date'] ?? null,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'status' => 'active',
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen vendor berhasil diunggah.',
            'data' => $document->load('documentType'),
        ], 201);
    }

    public function downloadVendorDocument(int $documentId): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $document = VendorDocument::findOrFail($documentId);

        return response()->download(
            Storage::disk('public')->path($document->file_path),
            $document->file_name
        );
    }

    public function destroyVendorDocument(int $documentId): JsonResponse
    {
        $document = VendorDocument::findOrFail($documentId);

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dokumen vendor berhasil dihapus.',
        ]);
    }

    public function documentTypes(Request $request): JsonResponse
    {
        $types = DocumentType::when($request->filled('is_active'), function ($q) use ($request) {
            $q->where('is_active', $request->boolean('is_active'));
        })->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $types,
        ]);
    }
}
