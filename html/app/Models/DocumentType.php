<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentType extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'document_types';

    protected $fillable = [
        'code',
        'name',
        'description',
        'required_for_method',
        'is_mandatory',
        'is_active',
    ];

    protected $casts = [
        'required_for_method' => 'array',
        'is_mandatory' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function packageDocuments()
    {
        return $this->hasMany(PackageDocument::class);
    }

    public function vendorDocuments()
    {
        return $this->hasMany(VendorDocument::class);
    }
}
