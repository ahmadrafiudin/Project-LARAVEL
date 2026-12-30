<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiveOrderDt extends Model
{
    use HasFactory;
    protected $table = 'tr_receiveorder_dt';

    protected $fillable = [
        'ro_id',
        'item_id',
        'item_description',
        'item_price',
        'qty_po',
        'item_amount',
        'qty_ro',
        'notes',
        'status_receive',
        'created_by',
        'updated_by',
    ];

    // Relasi One-to-Many ke tabel detail
    public function header()
    {
        return $this->belongsTo(ReceiveOrderHd::class, 'ro_id', 'id');
    }
}