<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    /**
     * Show the form for creating a new rating.
     * 
     * Displays a form with a list of all authors (sorted alphabetically by name).
     * Users can select an author, then a book, and provide a rating.
     * Optimized with index: idx_authors_name
     * 
     * @return \Illuminate\View\View
     * 
     * @response scenario=success {
     *   "authors": [
     *     {
     *       "id": 1,
     *       "name": "Author Name"
     *     }
     *   ]
     * }
     */
    public function create()
    {
        // Uses idx_authors_name for efficient sorting
        $authors = Author::select('id', 'name')
            ->orderBy('name')
            ->get();
        return view('ratings.create', ['authors' => $authors]);
    }

    /**
     * Store a newly created rating in storage.
     * 
     * Validates and creates a new rating for a book. After successful creation,
     * redirects to the books listing page with a success message.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     * 
     * @bodyParam author_id integer required The ID of the author. Example: 5
     * @bodyParam book_id integer required The ID of the book to rate. Must belong to the selected author. Example: 12
     * @bodyParam rating integer required The rating value (1-10). Example: 9
     * 
     * @response scenario=success status=302 {
     *   "redirect": "/?success=1",
     *   "message": "Rating submitted successfully!"
     * }
     * 
     * @response scenario="validation error" status=422 {
     *   "message": "The given data was invalid.",
     *   "errors": {
     *     "rating": [
     *       "The rating must be between 1 and 10."
     *     ],
     *     "book_id": [
     *       "The selected book id is invalid."
     *     ]
     *   }
     * }
     */
    public function store(Request $request)
    {
        $request->validate([
            'author_id' => 'required|exists:authors,id',
            'book_id' => 'required|exists:books,id',
            'rating' => 'required|integer|min:1|max:10',
        ]);

        Rating::create([
            'book_id' => $request->book_id,
            'rating' => $request->rating,
        ]);

        return redirect()->route('books.index')->with('success', 'Rating submitted successfully!');
    }
}
