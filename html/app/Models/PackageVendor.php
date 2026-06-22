<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageVendor extends Model
{
    use HasFactory;

    protected $table = 'package_vendors';

    protected $fillable = [
        'procurement_package_id',
        'vendor_id',
        'invitation_status',
        'invitation_date',
        'is_winner',
        'offered_amount',
        'negotiated_amount',
        'notes',
    ];

    protected $casts = [
        'is_winner' => 'boolean',
        'invitation_date' => 'date',
        'offered_amount' => 'decimal:2',
        'negotiated_amount' => 'decimal:2',
    ];

    public function procurementPackage()
    {
        return $this->belongsTo(ProcurementPackage::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
