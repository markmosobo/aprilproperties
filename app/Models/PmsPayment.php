<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsStatement;
use App\Models\User;

class PmsPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'statement_id',
        'amount_paid',
        'payment_date',
        'payment_method',
        'mpesa_code',
        'received_by',
        'notes',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    public function statement()
    {
        return $this->belongsTo(PmsStatement::class, 'statement_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
