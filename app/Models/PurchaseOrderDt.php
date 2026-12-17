<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDt extends Model
{
    use HasFactory;
    protected $table = 'tr_purchaseorder_dt';

    protected $fillable = [
            'po_id',
            'purch_id', 
            'item_id',
            'cat_id',
            'item_description', 
            'item_price',
            'qty',
            'item_amount',
            'is_active',
            'created_by',
            'updated_by',
    ];

    // Relasi One-to-Many ke tabel detail
    public function header()
    {
        return $this->belongsTo(PurchaseOrderHd::class, 'po_id', 'id');
    }
}