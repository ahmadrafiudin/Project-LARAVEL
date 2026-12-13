<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseRequestDt extends Model
{
    use HasFactory;
    protected $table = 'tr_purchaserequisition_dt';

    protected $fillable = [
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
        return $this->belongsTo(PurchaseRequestHd::class, 'purch_id', 'id');
    }
}