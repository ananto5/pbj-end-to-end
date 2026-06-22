<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageStepInstance extends Model
{
    use HasFactory;

    protected $table = 'package_step_instances';

    protected $fillable = [
        'package_workflow_instance_id',
        'workflow_step_definition_id',
        'name',
        'sequence',
        'status',
        'assigned_to',
        'checklist_completed',
        'started_at',
        'completed_at',
        'due_date',
        'notes',
    ];

    protected $casts = [
        'checklist_completed' => 'array',
        'sequence' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'due_date' => 'datetime',
    ];

    public function workflowInstance()
    {
        return $this->belongsTo(PackageWorkflowInstance::class);
    }

    public function stepDefinition()
    {
        return $this->belongsTo(WorkflowStepDefinition::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
