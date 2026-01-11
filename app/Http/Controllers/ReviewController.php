<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function getReviews()
    {
        $reviews = Review::select('review_id', 'review_text', 'rating', 'review_date', 'user_name')
            ->orderBy('review_date', 'desc')
            ->get();
            
        return response()->json([
            'success' => true,
            'reviews' => $reviews
        ]);
    }
    
    public function submitReview(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'comment' => 'required|string',
            'rating' => 'required|integer|between:1,5',
            'product_id' => 'required|integer'
        ]);
        
        Review::create([
            'product_id' => $request->product_id,
            'user_name' => $request->name,
            'review_text' => $request->comment,
            'rating' => $request->rating,
            'review_date' => now()
        ]);
        
        return redirect()->route('front.index')->with('success', 'Review berhasil dikirim!')->withFragment('review');
    }
}