<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'specialization',
        'experience_years',
        'bio',
        'price_per_session',
        'photo_path',
    ];
}
