<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageWorkflowInstance extends Model
{
    use HasFactory;

    protected $table = 'package_workflow_instances';

    protected $fillable = [
        'procurement_package_id',
        'workflow_definition_id',
        'status',
        'progress',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'progress' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function procurementPackage()
    {
        return $this->belongsTo(ProcurementPackage::class);
    }

    public function workflowDefinition()
    {
        return $this->belongsTo(WorkflowDefinition::class);
    }

    public function stepInstances()
    {
        return $this->hasMany(PackageStepInstance::class);
    }
}
