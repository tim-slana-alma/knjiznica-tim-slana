<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;

class AuthorController extends Controller
{
    public function index()
    {
        return Author::withCount('books')
            ->orderBy('last_name')
            ->get();
    }

    public function show(Author $author)
    {
        return $author->load('books');
    }

    public function books(Author $author)
    {
        return $author->books;
    }
}
