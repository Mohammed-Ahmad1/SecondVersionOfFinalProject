<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Featured Books: First 5 active books (ordered by created_at or ID)
        $featuredBooks = Book::with('author', 'category')
            ->where('status', 'Active')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Top Categories: By number of active books
        $topCategories = Category::withCount([
            'books' => fn($query) => $query->where('status', 'Active')
        ])
            ->orderByDesc('books_count')
            ->take(5)
            ->get();

        // Top Selling Books: Based on total quantity sold
        $topSellingBookIds = DB::table('order_items')
            ->join('books', 'order_items.product_id', '=', 'books.id')
            ->where('books.status', 'Active')
            ->select('books.id')
            ->groupBy('books.id')
            ->orderByRaw('SUM(order_items.quantity) DESC')
            ->limit(6)
            ->pluck('id');

        $topSellingBooks = collect();
        if ($topSellingBookIds->isNotEmpty()) {
            $topSellingBooks = Book::with('author', 'category')
                ->whereIn('id', $topSellingBookIds)
                ->get()
                ->sortBy(function ($book) use ($topSellingBookIds) {
                    return $topSellingBookIds->search($book->id);
                })
                ->values(); // Re-index to preserve order
        }

        // Fallback: If no sales, use latest active books
        if ($topSellingBooks->isEmpty()) {
            $topSellingBooks = Book::with('author', 'category')
                ->where('status', 'Active')
                ->orderBy('created_at', 'desc')
                ->take(6)
                ->get();
        }

        // Featured Authors: Most published active books
        $featuredAuthors = Author::withCount([
            'books' => fn($query) => $query->where('status', 'Active')
        ])
            ->orderByDesc('books_count')
            ->take(6)
            ->get();

        $readitTopBooks = $topSellingBooks->take(4);
        $topRatingBooks = $topSellingBooks->take(6);

        $news = [];

        return view('user.index', compact(
            'featuredBooks',
            'topCategories',
            'readitTopBooks',
            'topRatingBooks',
            'topSellingBooks',
            'featuredAuthors',
            'news'
        ));
    }
}