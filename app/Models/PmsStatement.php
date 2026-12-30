<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsProperty;
use App\Models\PmsPayment;
use App\Models\PmsTenant;
use App\Models\PmsTenancy;
use App\Models\PmsUnit;
use App\Models\InvoiceAudit;
use App\Models\SmsReminder;
use App\Models\SmsReceipt;

class PmsStatement extends Model
{
    use HasFactory;

        protected $fillable = 
    [
        'ref_no',
        'pms_property_id',
        'pms_tenant_id',
        'pms_unit_id',
        'pms_tenancy_id',
        'unit_number',
        'details',
        'total',
        'paid',
        'balance',
        'water_bill',
        'electricity_bill',
        'status',
        'payment_method',
        'mpesa_code',
        'sms_status',
        'rent_month',
        'paid_at',
        'deposit',
        'prev_arrears',
        'overpayment',
        'is_void',
        'voided_at',
        'voided_by',
        'void_reason'
    ];

    protected $casts = [
        'is_void' => 'boolean',
        'voided_at' => 'datetime',
    ];

    public function audits()
    {
        return $this->hasMany(
            InvoiceAudit::class,
            'invoice_id', // Foreign key on invoice_audits
            'id'           // Local key on pms_statements
        )->orderBy('created_at', 'desc');
    }

    public function tenant()
    {
        return $this->belongsTo(PmsTenant::class,'pms_tenant_id');
    }

    public function property(){
        return $this->belongsTo(PmsProperty::class, 'pms_property_id');
    }

    public function unit()
    {
        return $this->belongsTo(PmsUnit::class,'pms_unit_id');
    }

    public function tenancy()
    {
        return $this->belongsTo(PmsTenancy::class, 'pms_tenancy_id');
    }

    public function smsReminders()
    {
        return $this->hasMany(SmsReminder::class, 'statement_id');
    }

    public function smsReceipts()
    {
        return $this->hasMany(SmsReceipt::class, 'statement_id');
    }   
    
    public function payments()
    {
        return $this->hasMany(PmsPayment::class, 'statement_id');
    }

}
