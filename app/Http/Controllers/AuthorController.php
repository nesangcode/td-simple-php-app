<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Support\Facades\DB;

class AuthorController extends Controller
{
    /**
     * Display top 10 most famous authors.
     * 
     * Retrieves the top 10 authors based on the number of ratings they have received.
     * Only counts ratings where the rating value is greater than 5.
     * Authors are sorted by voter count in descending order.
     * Optimized with indexes: idx_ratings_rating_book, idx_books_author_title
     * 
     * @return \Illuminate\View\View
     * 
     * @response scenario=success {
     *   "authors": [
     *     {
     *       "id": 1,
     *       "name": "Author Name",
     *       "voter_count": 150
     *     },
     *     {
     *       "id": 2,
     *       "name": "Another Author",
     *       "voter_count": 142
     *     }
     *   ]
     * }
     */
    public function topAuthors()
    {
        // Optimized query using strategic indexes
        // idx_ratings_rating_book covers the WHERE ratings.rating > 5 condition
        // Foreign key indexes on books.author_id and ratings.book_id help with JOINs
        $authors = DB::table('authors')
            ->select(
                'authors.id',
                'authors.name',
                DB::raw('COUNT(ratings.id) as voter_count')
            )
            ->join('books', 'authors.id', '=', 'books.author_id')
            ->join('ratings', 'books.id', '=', 'ratings.book_id')
            ->where('ratings.rating', '>', 5)
            ->groupBy('authors.id', 'authors.name')
            ->orderByDesc('voter_count')
            ->limit(10)
            ->get();

        return view('authors.top', ['authors' => $authors]);
    }
}
