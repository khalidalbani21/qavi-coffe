<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with(['category', 'variants'])->where('product_status', 1)->get();
        $reviews = Review::orderBy('review_date', 'desc')->get();
        
        return view('front.index', compact('categories', 'products', 'reviews'));
    }
    
    public function location()
    {
        return view('front.location');
    }
}