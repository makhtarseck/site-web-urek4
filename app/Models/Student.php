<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'faculty',
        'institution',
        'year_of_study',
        'needs_housing',
        'current_address',
    ];

    // si vous souhaitez lier à un utilisateur enregistré
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
