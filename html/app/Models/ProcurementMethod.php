<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcurementMethod extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'procurement_methods';

    protected $fillable = [
        'code',
        'name',
        'short_name',
        'description',
        'regulation_reference',
        'min_value',
        'max_value',
        'is_active',
    ];

    protected $casts = [
        'min_value' => 'decimal:2',
        'max_value' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function procurementPackages()
    {
        return $this->hasMany(ProcurementPackage::class);
    }

    public function workflowDefinitions()
    {
        return $this->hasMany(WorkflowDefinition::class);
    }
}
