<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Author;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::withCount('books')
            ->orderBy('books_count', 'desc')
            ->take(6)
            ->get();

        return view('user.about', compact('authors'));
    }
public function show(Author $author)
{
    $author->load([
        'books' => fn($query) => $query
            ->where('status', 'Active')
            ->with('category')
            ->orderBy('created_at', 'desc')
    ]);

    return view('user.author-show', compact('author'));
}
}