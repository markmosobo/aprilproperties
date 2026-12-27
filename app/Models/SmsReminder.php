<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsTenant;
use App\Models\PmsStatement;

class SmsReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'statement_id',
        'pms_tenant_id',
        'subject',
        'message'
    ];

    public function statement()
    {
        return $this->belongsTo(PmsStatement::class, 'statement_id');
    }

    public function tenant()
    {
        return $this->belongsTo(PmsTenant::class, 'pms_tenant_id');
    }    
}
