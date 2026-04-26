<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'start_date',
        'end_date',
        'location',
        'address',
        'price',
        'capacity',
        'registered_count',
        'photo',
        'is_published',
        'requires_registration',
        'gallery',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'price' => 'decimal:2',
        'capacity' => 'integer',
        'registered_count' => 'integer',
        'is_published' => 'boolean',
        'requires_registration' => 'boolean',
        'gallery' => 'array',
    ];

    // Relationship with registrations
    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }
}
