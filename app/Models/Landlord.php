<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsProperty;

class Landlord extends Model
{
    use HasFactory;

    protected $fillable = [
        'landlord_type',
        'first_name',
        'last_name',
        'company_name',
        'contact_person',
        'email',
        'phone_no',
        'id_number',
        'registration_number',
        'postal_address',
        'physical_address',
        'address',
        'commission',
        'fixed_commission',
        'nid',
    ];

    public function properties()
    {
        return $this->hasMany(PmsProperty::class, 'landlord_id');
    }
}