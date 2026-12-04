<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsTenant;
use App\Models\PmsProperty;
use App\Models\PmsUnit;
use App\Models\PmsStatement;

class PmsTenancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'pms_tenant_id',
        'pms_property_id',
        'pms_unit_id',
        'start_date',
        'end_date',
        'monthly_rent',
        'deposit',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'monthly_rent' => 'decimal:2',
        'deposit' => 'decimal:2',
    ];

    public function tenant()
    {
        return $this->belongsTo(PmsTenant::class, 'pms_tenant_id');
    }

    public function property()
    {
        return $this->belongsTo(PmsProperty::class, 'pms_property_id');
    }

    public function unit()
    {
        return $this->belongsTo(PmsUnit::class, 'pms_unit_id');
    }

    public function statements()
    {
        return $this->hasMany(PmsStatement::class, 'pms_tenancy_id');
    }
}