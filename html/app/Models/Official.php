<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Official extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'officials';

    protected $fillable = [
        'employee_id',
        'name',
        'position',
        'rank',
        'phone',
        'email',
        'organizational_unit_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function organizationalUnit()
    {
        return $this->belongsTo(OrganizationalUnit::class);
    }

    public function procurementPackagesAsPpk()
    {
        return $this->hasMany(ProcurementPackage::class, 'ppk_official_id');
    }

    public function procurementPackagesAsPejabatPengadaan()
    {
        return $this->hasMany(ProcurementPackage::class, 'pejabat_pengadaan_official_id');
    }
}
