<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentRequestHd extends Model
{
    use HasFactory;
    protected $table = 'tr_paymentrequest_hd';

    protected $fillable = [
            'pr_no',
            'pr_date', 
            'po_id', 
            'po_no',
            'supplier_id',
            'description', 
            'total_amount',
            'invoice_no',
            'invoice_amount',
            'invoice_date',
            'invoice_receive_date',
            'status',
            'is_active',
            'created_by',
            'updated_by',
    ];

    // Relasi One-to-Many ke tabel detail
    public function details()
    {
        return $this->hasMany(PaymentRequestDt::class, 'pr_id', 'id');
    }
}