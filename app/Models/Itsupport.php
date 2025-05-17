<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Itsupport extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'created_by',
        'image_path',
        'status',
        'reply'
    ];

    public function author()
    {
        return $this->belongsTo(User::class,'created_by');
    }
}
