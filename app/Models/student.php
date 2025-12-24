<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student extends Model
{
      use HasFactory;

    // Table associée
    protected $table = 'students';

    // Champs assignables
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'course',
    ];
}


