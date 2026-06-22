<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcurementPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'procurement_packages';

    protected $fillable = [
        'kode',
        'name',
        'description',
        'procurement_category_id',
        'procurement_method_id',
        'organizational_unit_id',
        'ppk_official_id',
        'pejabat_pengadaan_official_id',
        'pagu_amount',
        'estimated_amount',
        'contract_amount',
        'status',
        'compliance_status',
        'compliance_notes',
        'workflow_progress',
        'fiscal_year',
        'planned_start_date',
        'planned_end_date',
        'actual_start_date',
        'actual_end_date',
        'workflow_definition_id',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'pagu_amount' => 'decimal:2',
        'estimated_amount' => 'decimal:2',
        'contract_amount' => 'decimal:2',
        'workflow_progress' => 'integer',
        'fiscal_year' => 'integer',
        'planned_start_date' => 'date',
        'planned_end_date' => 'date',
        'actual_start_date' => 'date',
        'actual_end_date' => 'date',
    ];

    public function procurementCategory()
    {
        return $this->belongsTo(ProcurementCategory::class);
    }

    public function procurementMethod()
    {
        return $this->belongsTo(ProcurementMethod::class);
    }

    public function organizationalUnit()
    {
        return $this->belongsTo(OrganizationalUnit::class);
    }

    public function ppkOfficial()
    {
        return $this->belongsTo(Official::class, 'ppk_official_id');
    }

    public function pejabatPengadaanOfficial()
    {
        return $this->belongsTo(Official::class, 'pejabat_pengadaan_official_id');
    }

    public function workflowDefinition()
    {
        return $this->belongsTo(WorkflowDefinition::class);
    }

    public function packageItems()
    {
        return $this->hasMany(PackageItem::class);
    }

    public function packageVendors()
    {
        return $this->hasMany(PackageVendor::class);
    }

    public function workflowInstances()
    {
        return $this->hasMany(PackageWorkflowInstance::class);
    }

    public function documents()
    {
        return $this->hasMany(PackageDocument::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
