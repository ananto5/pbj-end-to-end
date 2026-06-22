<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FiscalYearLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fiscal_year_logs';

    protected $fillable = [
        'fiscal_year',
        'organizational_unit_id',
        'total_budget',
        'allocated_budget',
        'realized_budget',
        'status',
        'notes',
    ];

    protected $casts = [
        'fiscal_year' => 'integer',
        'total_budget' => 'decimal:2',
        'allocated_budget' => 'decimal:2',
        'realized_budget' => 'decimal:2',
    ];

    public function organizationalUnit()
    {
        return $this->belongsTo(OrganizationalUnit::class);
    }

    public function remainingBudget(): float
    {
        return (float) $this->total_budget - (float) $this->allocated_budget;
    }

    public function utilizationPercentage(): float
    {
        if ((float) $this->total_budget === 0.0) {
            return 0;
        }
        return round(((float) $this->realized_budget / (float) $this->total_budget) * 100, 2);
    }
}
