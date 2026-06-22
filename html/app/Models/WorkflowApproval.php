<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkflowApproval extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'workflow_approvals';

    protected $fillable = [
        'package_workflow_instance_id',
        'package_step_instance_id',
        'approver_id',
        'action',
        'status',
        'comments',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function workflowInstance()
    {
        return $this->belongsTo(PackageWorkflowInstance::class);
    }

    public function stepInstance()
    {
        return $this->belongsTo(PackageStepInstance::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
