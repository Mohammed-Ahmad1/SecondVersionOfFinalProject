<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Author;

class AboutController extends Controller
{

public function index()
{
    $authors = Author::withCount('books')->orderBy('books_count', 'desc')->take(6)->get();
    return view('user.about', compact('authors'));
}
}