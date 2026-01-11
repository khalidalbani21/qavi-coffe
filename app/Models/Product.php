<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'tb_product';
    protected $primaryKey = 'product_id';
    protected $fillable = ['category_id', 'product_name', 'product_price', 'product_description', 'product_image', 'product_status', 'average_rating'];
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
    public function variants()
    {
        return $this->hasMany(ProductVariant::class, 'product_id', 'product_id');
    }
    
    public function reviews()
    {
        return $this->hasMany(Review::class, 'product_id', 'product_id');
    }
}