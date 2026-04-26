<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'title',
        'description',
        'file_path',
        'is_approved',
        'uploaded_by',
        'category',
        'faculty',
        'year',
        'subject',
        'teacher',
        'file_name',
        'file_size',
        'file_type',
    ];
}
