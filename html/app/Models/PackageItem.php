<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PackageItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'package_items';

    protected $fillable = [
        'procurement_package_id',
        'item_number',
        'name',
        'specification',
        'quantity',
        'unit',
        'unit_price',
        'total_price',
        'negotiated_price',
        'cp_code',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'negotiated_price' => 'decimal:2',
        'item_number' => 'integer',
    ];

    public function procurementPackage()
    {
        return $this->belongsTo(ProcurementPackage::class);
    }
}
