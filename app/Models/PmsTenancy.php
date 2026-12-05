<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsTenant;
use App\Models\PmsProperty;
use App\Models\PmsUnit;
use App\Models\PmsStatement;
use App\Models\PmsTenancyReconciliation;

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
        'superseded_by_tenancy_id',
        'reconciled_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'monthly_rent' => 'decimal:2',
        'deposit' => 'decimal:2',
        'reconciled_at' => 'datetime',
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

    /*
    |--------------------------------------------------------------------------
    | Reconciliation relationships
    |--------------------------------------------------------------------------
    */

    public function supersededBy()
    {
        return $this->belongsTo(
            PmsTenancy::class,
            'superseded_by_tenancy_id'
        );
    }

    public function supersededTenancies()
    {
        return $this->hasMany(
            PmsTenancy::class,
            'superseded_by_tenancy_id'
        );
    }

    public function reconciliations()
    {
        return $this->hasMany(
            PmsTenancyReconciliation::class,
            'duplicate_tenancy_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Query scopes
    |--------------------------------------------------------------------------
    */

    public function scopeCanonical($query)
    {
        return $query->whereNull('superseded_by_tenancy_id');
    }

    public function scopeInvoiceEligible($query)
    {
        return $query
            ->whereNull('superseded_by_tenancy_id')
            ->whereNull('end_date')
            ->where('status', 1);
    }    
}