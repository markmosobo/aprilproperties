<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsStatement;
use App\Models\User;


class InvoiceAudit extends Model
{
    use HasFactory;
    protected $table = 'invoice_audits';

    public $timestamps = false;

    protected $fillable = [
        'invoice_id',
        'user_id',
        'action',
        'description',
        'old_values',
        'new_values',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function statement()
    {
        return $this->belongsTo(
            PmsStatement::class,
            'invoice_id',
            'id'
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }    
}
