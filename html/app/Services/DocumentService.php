<?php

namespace App\Services;

use App\Models\PackageDocument;
use App\Models\VendorDocument;
use App\Models\DocumentType;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Exception;

class DocumentService
{
    public function uploadPackageDocument(int $packageId, UploadedFile $file, array $data): PackageDocument
    {
        return DB::transaction(function () use ($packageId, $file, $data) {
            $path = $file->store('procurement-documents/' . $packageId, 'public');

            $document = PackageDocument::create([
                'procurement_package_id' => $packageId,
                'document_type_id' => $data['document_type_id'] ?? null,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'uploaded_by' => Auth::id(),
                'status' => $data['status'] ?? 'active',
                'notes' => $data['notes'] ?? null,
            ]);

            $this->logActivity('package_document_uploaded', $document);

            return $document;
        });
    }

    public function uploadVendorDocument(int $vendorId, UploadedFile $file, array $data): VendorDocument
    {
        return DB::transaction(function () use ($vendorId, $file, $data) {
            $path = $file->store('vendor-documents/' . $vendorId, 'public');

            $document = VendorDocument::create([
                'vendor_id' => $vendorId,
                'document_type_id' => $data['document_type_id'] ?? null,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'number' => $data['number'] ?? null,
                'issued_date' => $data['issued_date'] ?? null,
                'expiry_date' => $data['expiry_date'] ?? null,
                'status' => $data['status'] ?? 'active',
                'notes' => $data['notes'] ?? null,
            ]);

            $this->logActivity('vendor_document_uploaded', $document);

            return $document;
        });
    }

    public function getPackageDocuments(int $packageId, ?int $documentTypeId = null)
    {
        $query = PackageDocument::with(['documentType', 'uploader'])
            ->where('procurement_package_id', $packageId);

        if ($documentTypeId) {
            $query->where('document_type_id', $documentTypeId);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getVendorDocuments(int $vendorId, ?int $documentTypeId = null)
    {
        $query = VendorDocument::with(['documentType'])
            ->where('vendor_id', $vendorId);

        if ($documentTypeId) {
            $query->where('document_type_id', $documentTypeId);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function getRequiredDocuments(int $procurementMethodId): array
    {
        return DocumentType::where('is_active', true)
            ->whereJsonContains('required_for_method', $procurementMethodId)
            ->orderBy('name')
            ->get()
            ->toArray();
    }

    public function checkDocumentCompleteness(int $packageId, int $procurementMethodId): array
    {
        $requiredTypes = DocumentType::where('is_active', true)
            ->where('is_mandatory', true)
            ->whereJsonContains('required_for_method', $procurementMethodId)
            ->get();

        $uploadedTypeIds = PackageDocument::where('procurement_package_id', $packageId)
            ->where('status', 'active')
            ->pluck('document_type_id')
            ->toArray();

        $missing = $requiredTypes->filter(fn($type) => !in_array($type->id, $uploadedTypeIds));

        return [
            'is_complete' => $missing->isEmpty(),
            'required_count' => $requiredTypes->count(),
            'uploaded_count' => $requiredTypes->count() - $missing->count(),
            'missing_documents' => $missing->values()->toArray(),
        ];
    }

    public function getExpiringDocuments(int $daysThreshold = 30)
    {
        $thresholdDate = now()->addDays($daysThreshold);

        return VendorDocument::with(['vendor', 'documentType'])
            ->where('status', 'active')
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', $thresholdDate)
            ->whereDate('expiry_date', '>=', now())
            ->orderBy('expiry_date')
            ->get();
    }

    public function deleteDocument(PackageDocument $document): void
    {
        DB::transaction(function () use ($document) {
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            $this->logActivity('package_document_deleted', $document);
            $document->delete();
        });
    }

    public function deleteVendorDocument(VendorDocument $document): void
    {
        DB::transaction(function () use ($document) {
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            $this->logActivity('vendor_document_deleted', $document);
            $document->delete();
        });
    }

    public function updateStatus(PackageDocument $document, string $status, ?string $notes = null): PackageDocument
    {
        $document->update([
            'status' => $status,
            'notes' => $notes ?? $document->notes,
        ]);

        return $document->fresh();
    }

    private function logActivity(string $action, $document): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => get_class($document),
            'model_id' => $document->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
