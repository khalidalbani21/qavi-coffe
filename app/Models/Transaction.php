<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'tb_transactions';
    protected $primaryKey = 'transaction_id';
    protected $fillable = ['order_code', 'status', 'payment_method', 'payment_payload', 'product_id', 'variant_name', 'customer_name', 'quantity', 'total_price', 'transaction_date'];
    
    protected $dates = ['transaction_date'];
    
    protected $casts = [
        'total_price' => 'decimal:2',
        'transaction_date' => 'datetime'
    ];
    
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}