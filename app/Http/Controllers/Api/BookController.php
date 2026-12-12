<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('author')->orderBy('title');

        if ($request->filled('search')) {
            $books->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );
        }

        if ($request->filled('language')) {
            $books->where('language', $request->language);
        }

        return $books->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'author_id' => 'required|exists:authors,id',
            'title' => 'required|string|max:255',
            'isbn' => 'required|digits:13|unique:books,isbn',
            'pages' => 'required|integer|min:1',
            'language' => 'sometimes|string|size:2',
            'published_at' => 'nullable|date',
            'subtitle' => 'nullable|string|max:255',
        ]);

        $book = Book::create($data);

        return response()->json($book->load('author'), 201);
    }

    public function show(Book $book)
    {
        return $book->load('author');
    }
}
