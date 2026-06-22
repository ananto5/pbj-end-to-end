<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vendors';

    protected $fillable = [
        'company_name',
        'trade_name',
        'npwp',
        'nib',
        'siup_number',
        'nib_number',
        'vendor_type',
        'address',
        'city',
        'province',
        'postal_code',
        'phone',
        'email',
        'website',
        'contact_person',
        'contact_phone',
        'contact_email',
        'bank_name',
        'bank_branch',
        'account_number',
        'account_name',
        'business_fields',
        'classification',
        'is_blacklisted',
        'blacklist_reason',
        'blacklist_date',
        'is_active',
    ];

    protected $casts = [
        'business_fields' => 'array',
        'is_blacklisted' => 'boolean',
        'is_active' => 'boolean',
        'blacklist_date' => 'date',
    ];

    public function packageVendors()
    {
        return $this->hasMany(PackageVendor::class);
    }

    public function vendorDocuments()
    {
        return $this->hasMany(VendorDocument::class);
    }

    public function evaluations()
    {
        return $this->hasMany(VendorEvaluation::class);
    }
}
