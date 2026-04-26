<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BureauMember extends Model
{
    protected $fillable = [
        'name',
        'position',
        'faculty',
        'level',
        'commune',
        'phone',
        'email',
        'description',
        'photo',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];
}
