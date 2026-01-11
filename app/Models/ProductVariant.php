<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $table = 'tb_product_variants';
    protected $primaryKey = 'variant_id';
    protected $fillable = ['product_id', 'variant_name', 'variant_price'];
    public $timestamps = false;
    
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}