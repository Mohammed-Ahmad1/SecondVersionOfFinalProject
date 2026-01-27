<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = Wishlist::where('user_id', auth()->id())
            ->with('book', 'book.author', 'book.category')
            ->latest()
            ->paginate(4);

        return view('user.wishlist', compact('wishlist'));
    }

    public function add(Request $request, $bookId)
    {
        Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'book_id' => $bookId
        ]);

        return response()->json(['success' => true]);
    }

    public function remove(Request $request, $id): JsonResponse
    {
        $deleted = Wishlist::where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        if ($deleted) {
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }
}