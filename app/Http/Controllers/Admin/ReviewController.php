<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user', 'book'])->orderBy('created_at', 'desc');
        
        // Filter by approval status
        if ($request->has('approval_status') && $request->approval_status !== '') {
            $query->where('is_approved', $request->approval_status === 'approved');
        }
        
        // Filter by rating
        if ($request->has('rating') && $request->rating !== '') {
            $query->where('rating', $request->rating);
        }
        
        $reviews = $query->paginate(10);
        
        return view('admin.reviews', compact('reviews'));
    }

    public function show(Review $review)
    {
        return view('admin.reviews-show', compact('review'));
    }

    public function edit(Review $review)
    {
        return view('admin.reviews-edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string',
            'is_approved' => 'required|boolean',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => $request->is_approved,
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review updated successfully!');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully!');
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review approved successfully!');
    }

    public function reject(Review $review)
    {
        $review->update(['is_approved' => false]);

        return redirect()->route('admin.reviews.index')->with('success', 'Review rejected successfully!');
    }
}