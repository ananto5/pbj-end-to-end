<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BudgetSource extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'budget_sources';

    protected $fillable = [
        'code',
        'name',
        'description',
        'fiscal_year',
        'total_amount',
        'used_amount',
        'source_type',
        'is_active',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'used_amount' => 'decimal:2',
        'fiscal_year' => 'integer',
        'is_active' => 'boolean',
    ];

    public function procurementPackages()
    {
        return $this->hasMany(ProcurementPackage::class);
    }

    public function remainingAmount(): float
    {
        return (float) $this->total_amount - (float) $this->used_amount;
    }
}
