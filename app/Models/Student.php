<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'nisn',
        'name',
        'birth_date',
        'address',
        'gender',
    ];

    protected $casts = [
        'nisn' => 'string',
        'birth_date' => 'date',
    ];
}
