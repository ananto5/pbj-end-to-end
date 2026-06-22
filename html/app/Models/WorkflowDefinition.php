<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkflowDefinition extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'workflow_definitions';

    protected $fillable = [
        'code',
        'name',
        'description',
        'procurement_method_id',
        'is_active',
        'version',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'version' => 'integer',
    ];

    public function procurementMethod()
    {
        return $this->belongsTo(ProcurementMethod::class);
    }

    public function steps()
    {
        return $this->hasMany(WorkflowStepDefinition::class);
    }

    public function procurementPackages()
    {
        return $this->hasMany(ProcurementPackage::class);
    }

    public function workflowInstances()
    {
        return $this->hasMany(PackageWorkflowInstance::class);
    }
}
