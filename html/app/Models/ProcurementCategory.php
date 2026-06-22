<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcurementCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'procurement_categories';

    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function procurementPackages()
    {
        return $this->hasMany(ProcurementPackage::class);
    }
}
