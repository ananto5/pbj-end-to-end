<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorEvaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vendor_evaluations';

    protected $fillable = [
        'vendor_id',
        'procurement_package_id',
        'evaluator_id',
        'quality_score',
        'delivery_score',
        'service_score',
        'price_score',
        'total_score',
        'rating',
        'comments',
        'evaluation_date',
    ];

    protected $casts = [
        'quality_score' => 'decimal:2',
        'delivery_score' => 'decimal:2',
        'service_score' => 'decimal:2',
        'price_score' => 'decimal:2',
        'total_score' => 'decimal:2',
        'evaluation_date' => 'date',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function procurementPackage()
    {
        return $this->belongsTo(ProcurementPackage::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }
}
