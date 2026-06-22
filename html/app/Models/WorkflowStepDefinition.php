<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkflowStepDefinition extends Model
{
    use HasFactory;

    protected $table = 'workflow_step_definitions';

    protected $fillable = [
        'workflow_definition_id',
        'code',
        'name',
        'description',
        'sequence',
        'assignee_role',
        'checklist',
        'required_documents',
        'is_skippable',
        'sla_days',
    ];

    protected $casts = [
        'checklist' => 'array',
        'required_documents' => 'array',
        'is_skippable' => 'boolean',
        'sequence' => 'integer',
        'sla_days' => 'integer',
    ];

    public function workflowDefinition()
    {
        return $this->belongsTo(WorkflowDefinition::class);
    }

    public function stepInstances()
    {
        return $this->hasMany(PackageStepInstance::class);
    }
}
