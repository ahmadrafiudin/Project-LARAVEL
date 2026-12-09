<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'supplier';

    protected $fillable = [
        'supplier_code',
        'supplier_name', 
        'email', 
        'phone', 
        'address', 
        'pic', 
        'npwp', 
        'is_active',
        'created_by',
        'updated_by',
    ];
}
