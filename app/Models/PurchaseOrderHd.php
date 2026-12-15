<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderHd extends Model
{
    use HasFactory;
    protected $table = 'tr_purchaseorder_hd';

    protected $fillable = [
            'po_no', 
            'supplier_id',
            'description', 
            'total_amount',
            'status',
            'is_active',
            'created_by',
            'updated_by',
    ];

    // Relasi One-to-Many ke tabel detail
    public function details()
    {
        return $this->hasMany(PurchaseOrderDt::class, 'po_id', 'id');
    }
}