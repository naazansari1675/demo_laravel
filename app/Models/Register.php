<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Use Authenticatable if you want auth features
use Illuminate\Notifications\Notifiable;

class Register extends Authenticatable
{
    use HasFactory, Notifiable;

    // Table name (optional if table name is 'registers', Laravel assumes plural)
    protected $table = 'register';

    // Columns that can be mass assigned
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
    ];

    // Hide sensitive fields like password
    protected $hidden = [
        'password',
    ];
}
