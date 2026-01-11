<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $table = 'tb_reviews';
    protected $primaryKey = 'review_id';
    protected $fillable = ['product_id', 'user_id', 'user_name', 'rating', 'review_text'];
    public $timestamps = false;
    
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}