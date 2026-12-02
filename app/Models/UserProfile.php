<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;
    protected $table = 'users';

    protected $fillable = [
            'user_code',
            'name', 
            'email', 
            'password',
            'is_active',
            'created_by',
            'updated_by',
    ];
}