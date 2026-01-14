<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = [
        'name',
        'coach_name',
        'leader_name',
        'founded_year',
        'location',
    ];
}
