<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    /**
     * Display a listing of books with filters.
     * 
     * Retrieves books sorted by average rating (descending) with optional search filtering.
     * Books can be filtered by title or author name using the search parameter.
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     * 
     * @queryParam limit integer Maximum number of books to return. Example: 20
     * @queryParam search string Filter books by title or author name. Example: Harry
     * 
     * @response scenario=success {
     *   "books": [
     *     {
     *       "id": 1,
     *       "title": "Book Title",
     *       "author_name": "Author Name",
     *       "category_name": "Category Name",
     *       "average_rating": 8.5,
     *       "voter_count": 42
     *     }
     *   ],
     *   "limit": 10,
     *   "search": ""
     * }
     */
    public function index(Request $request)
    {
        $limit = $request->input('limit', 10);
        $search = $request->input('search', '');

        // Optimized query with strategic use of indexes
        // Uses composite indexes: idx_books_author_title, idx_ratings_book_rating
        $query = DB::table('books')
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

        // Apply search filter with indexed columns
        // Uses indexes: idx_books_title, idx_authors_name
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                // For better LIKE performance with indexes, avoid leading wildcards when possible
                $q->where('books.title', 'LIKE', "%{$search}%")
                  ->orWhere('authors.name', 'LIKE', "%{$search}%");
            });
        }

        // Order by calculated average rating descending
        // The HAVING clause can be added if we need to filter by average_rating
        $books = $query->orderByDesc('average_rating')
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
     * 
     * Retrieves all books written by a specific author, ordered alphabetically by title.
     * Returns JSON response suitable for AJAX requests.
     * Optimized with composite index: idx_books_author_title
     * 
     * @param int $authorId The ID of the author
     * @return \Illuminate\Http\JsonResponse
     * 
     * @urlParam authorId integer required The author ID. Example: 5
     * 
     * @response scenario=success [
     *   {
     *     "id": 1,
     *     "title": "Book Title 1"
     *   },
     *   {
     *     "id": 2,
     *     "title": "Book Title 2"
     *   }
     * ]
     * 
     * @response status=404 scenario="author not found" {
     *   "message": "No books found for this author"
     * }
     */
    public function getBooksByAuthor($authorId)
    {
        // Uses composite index idx_books_author_title for optimal performance
        // Index covers both WHERE and ORDER BY clauses
        $books = DB::table('books')
            ->select('id', 'title')
            ->where('author_id', $authorId)
            ->orderBy('title')
            ->get();

        return response()->json($books);
    }
}
