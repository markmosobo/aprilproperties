<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsTenancy;

class PmsTenancyReconciliation extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'duplicate_tenancy_id',
        'canonical_tenancy_id',
        'original_tenant_id',
        'resulting_tenant_id',
        'reconciled_by',
        'reason',
        'snapshot',
    ];

    protected $casts = [
        'snapshot' => 'array',
    ];

    public function duplicateTenancy()
    {
        return $this->belongsTo(
            PmsTenancy::class,
            'duplicate_tenancy_id'
        );
    }

    public function canonicalTenancy()
    {
        return $this->belongsTo(
            PmsTenancy::class,
            'canonical_tenancy_id'
        );
    }
}
