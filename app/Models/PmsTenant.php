<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\PmsProperty;
use App\Models\PmsTenancy;
use App\Models\PmsUnit;

class PmsTenant extends Model
{
    use HasFactory;

        protected $fillable = 
    [
        'first_name',
        'middle_name',
        'last_name',
        'id_number',
        'email_address',
        'phone_number',
        'pms_unit_id',
        'pms_property_id',
        'status',
        'vacated_at',
        // Tenant consolidation fields
        'consolidated_into_tenant_id',
        'consolidated_at'
    ];

    protected $casts = [
        'consolidated_into_tenant_id' => 'integer',
        'consolidated_at' => 'datetime',
    ];

    public function unit()
    {
        return $this->belongsTo(PmsUnit::class,'pms_unit_id');
    }

    public function property(){
        return $this->belongsTo(PmsProperty::class, 'pms_property_id');
    } 
    
    public function tenancies()
    {
        return $this->hasMany(PmsTenancy::class, 'pms_tenant_id');
    }

    public function activeTenancies()
    {
        return $this->hasMany(PmsTenancy::class, 'pms_tenant_id')
            ->where('status', 1);
    } 
    
    /*
    |--------------------------------------------------------------------------
    | CONSOLIDATION RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // The master tenant this profile was consolidated into.
    public function consolidatedInto()
    {
        return $this->belongsTo(
            PmsTenant::class,
            'consolidated_into_tenant_id'
        );
    }

    // All duplicate profiles absorbed by this master tenant.
    public function consolidatedProfiles()
    {
        return $this->hasMany(
            PmsTenant::class,
            'consolidated_into_tenant_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPES
    |--------------------------------------------------------------------------
    */

    // Return only independent tenant identities.
    public function scopePrimaryProfiles(Builder $query)
    {
        return $query->whereNull(
            'consolidated_into_tenant_id'
        );
    }

    // Return only profiles that have been absorbed.
    public function scopeConsolidated(Builder $query)
    {
        return $query->whereNotNull(
            'consolidated_into_tenant_id'
        );
    }

    // Return only profiles that have not been absorbed.
    public function scopeNotConsolidated(Builder $query)
    {
        return $query->whereNull(
            'consolidated_into_tenant_id'
        );
    }    
}
