<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration adds strategic indexes to optimize the most common queries:
     * 1. Search by book title or author name (LIKE queries)
     * 2. Filter ratings by value (rating > 5)
     * 3. Join operations between tables
     * 4. Ordering by calculated aggregates
     */
    public function up(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            // Index for LIKE search queries on author name
            // Used in BookController@index search functionality
            $table->index('name', 'idx_authors_name');
        });

        Schema::table('books', function (Blueprint $table) {
            // Index for LIKE search queries on book title
            // Also helps with ORDER BY title in getBooksByAuthor
            $table->index('title', 'idx_books_title');
            
            // Composite index for common join + filter patterns
            // Optimizes queries that filter by author and order by title
            $table->index(['author_id', 'title'], 'idx_books_author_title');
            
            // Composite index for category joins
            $table->index(['category_id', 'author_id'], 'idx_books_category_author');
        });

        Schema::table('ratings', function (Blueprint $table) {
            // Index on rating column for WHERE rating > 5 queries
            // Used in AuthorController@topAuthors
            $table->index('rating', 'idx_ratings_rating');
            
            // Composite index combining book_id (FK) and rating
            // Optimizes JOIN + WHERE operations on ratings table
            // Covers both the foreign key lookup and rating filter in a single index
            $table->index(['book_id', 'rating'], 'idx_ratings_book_rating');
            
            // Additional index for covering index optimization
            // Helps with COUNT aggregations in complex queries
            $table->index(['rating', 'book_id'], 'idx_ratings_rating_book');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            $table->dropIndex('idx_authors_name');
        });

        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex('idx_books_title');
            $table->dropIndex('idx_books_author_title');
            $table->dropIndex('idx_books_category_author');
        });

        Schema::table('ratings', function (Blueprint $table) {
            $table->dropIndex('idx_ratings_rating');
            $table->dropIndex('idx_ratings_book_rating');
            $table->dropIndex('idx_ratings_rating_book');
        });
    }
};
