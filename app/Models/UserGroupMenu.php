<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserGroupMenu extends Model
{
    use HasFactory;
    protected $table = 'user_group';

    protected $fillable = [
            'user_id',
            'gm_id', 
            'is_active',
            'created_by',
            'updated_by',
    ];
}