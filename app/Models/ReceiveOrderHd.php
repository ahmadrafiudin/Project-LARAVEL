<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiveOrderHd extends Model
{
    use HasFactory;
    protected $table = 'tr_receiveorder_hd';


    protected $fillable = [
        'ro_no',
        'ro_date',
        'do_no',
        'do_date',
        'supplier_id',
        'po_no',
        'total_amount',
        'expedition_name',
        'courier',
        'status',
        'is_active',
        'created_by',
        'updated_by',
    ];

    // Relasi One-to-Many ke tabel detail
    public function details()
    {
        return $this->hasMany(ReceiveOrderDt::class, 'ro_id', 'id');
    }
}