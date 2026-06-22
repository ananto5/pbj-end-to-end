<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorDocument extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vendor_documents';

    protected $fillable = [
        'vendor_id',
        'document_type_id',
        'file_name',
        'file_path',
        'file_size',
        'mime_type',
        'number',
        'issued_date',
        'expiry_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'issued_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }
}
