<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    /**
     * Display a listing of books with filters.
     */
    public function index(Request $request)
    {
        $limit = $request->input('limit', 10);
        $search = $request->input('search', '');

        // Query to get books with average rating and voter count
        $query = Book::query()
            ->select(
                'books.id',
                'books.title',
                'authors.name as author_name',
                'book_categories.name as category_name',
                DB::raw('COALESCE(AVG(ratings.rating), 0) as average_rating'),
                DB::raw('COUNT(ratings.id) as voter_count')
            )
            ->join('authors', 'books.author_id', '=', 'authors.id')
            ->join('book_categories', 'books.category_id', '=', 'book_categories.id')
            ->leftJoin('ratings', 'books.id', '=', 'ratings.book_id')
            ->groupBy('books.id', 'books.title', 'authors.name', 'book_categories.name');

        // Apply search filter
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('books.title', 'LIKE', "%{$search}%")
                  ->orWhere('authors.name', 'LIKE', "%{$search}%");
            });
        }

        // Order by average rating descending
        $books = $query->orderBy('average_rating', 'DESC')
            ->limit($limit)
            ->get();

        return view('books.index', [
            'books' => $books,
            'limit' => $limit,
            'search' => $search
        ]);
    }

    /**
     * Get books by author (for AJAX request)
     */
    public function getBooksByAuthor($authorId)
    {
        $books = Book::where('author_id', $authorId)
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        return response()->json($books);
    }
}
