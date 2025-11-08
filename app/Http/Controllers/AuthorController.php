<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Support\Facades\DB;

class AuthorController extends Controller
{
    /**
     * Display top 10 most famous authors.
     * Only count voters with rating greater than 5.
     */
    public function topAuthors()
    {
        $authors = Author::query()
            ->select(
                'authors.id',
                'authors.name',
                DB::raw('COUNT(ratings.id) as voter_count')
            )
            ->join('books', 'authors.id', '=', 'books.author_id')
            ->join('ratings', 'books.id', '=', 'ratings.book_id')
            ->where('ratings.rating', '>', 5)
            ->groupBy('authors.id', 'authors.name')
            ->orderBy('voter_count', 'DESC')
            ->limit(10)
            ->get();

        return view('authors.top', ['authors' => $authors]);
    }
}
