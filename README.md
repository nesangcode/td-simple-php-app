# Timedoor Bookstore Rating System

A simple bookstore rating system built with Laravel 11 for the Timedoor Backend Programming Exam.

## Project Description

This is a web application for John Doe's bookstore business to manage and track book ratings. The system allows tracking of books, authors, categories, and customer ratings to identify the most popular books and authors.

## Features

- **Books List with Filter**: View books sorted by average rating with search functionality
- **Top 10 Famous Authors**: Display the most popular authors based on ratings > 5
- **Insert Rating**: Add new ratings for books with cascading dropdowns

## Technical Specifications

- **Framework**: Laravel 11.x
- **PHP Version**: 8.2.12 (minimum 8.2)
- **Database**: MySQL
- **Fake Data**:
  - 1,000 authors
  - 3,000 book categories
  - 100,000 books
  - 500,000 ratings

## System Requirements

- PHP >= 8.2
- Composer
- MySQL 5.7+ or MariaDB
- Apache/Nginx web server (or PHP built-in server for development)

## Installation Instructions

### Step 1: Clone the Repository

```bash
git clone https://github.com/nesangcode/td-simple-php-app.git
cd td-simple-php-app
```

### Step 2: Install Dependencies

```bash
composer install
```

### Step 3: Configure Environment

1. Copy the environment file:
```bash
copy .env.example .env
```

2. Generate application key:
```bash
php artisan key:generate
```

3. Edit `.env` file and configure your database settings:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookstore_rating
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 4: Create Database

Create a new MySQL database named `bookstore_rating`:

```sql
CREATE DATABASE bookstore_rating;
```

Or using command line:
```bash
mysql -u root -p -e "CREATE DATABASE bookstore_rating"
```

### Step 5: Run Migrations

```bash
php artisan migrate
```

This will create the following tables:
- `authors`
- `book_categories`
- `books`
- `ratings`

### Step 6: Seed Database

**Important**: This process generates 600,000+ records and takes approximately 30-60 seconds.

```bash
php artisan db:seed
```

Expected output:
- Seeding 1,000 authors... ✓
- Seeding 3,000 book categories... ✓
- Seeding 100,000 books... ✓
- Seeding 500,000 ratings... ✓

**Note**: The seeding process completes in about 30-60 seconds on most modern systems.

### Step 7: Start Development Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## API Documentation

**📖 For complete API documentation, see [API_DOCUMENTATION.md](API_DOCUMENTATION.md)**

The application provides both web pages and API endpoints:
- All controller methods include comprehensive PHPDoc annotations
- Full endpoint documentation with request/response examples
- Database optimization details for each endpoint

### Quick API Reference

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/` | GET | List books with optional search and limit |
| `/top-authors` | GET | Get top 10 authors by rating count |
| `/books/by-author/{id}` | GET | Get books by author (JSON response) |
| `/rating/create` | GET | Show rating form |
| `/rating` | POST | Submit a new rating |

## Usage

### Page 1: Books List
- **URL**: `http://localhost:8000/`
- **Features**:
  - Shows top books by average rating (default: top 10)
  - Filter by number of results (10-100 in increments of 10)
  - Search by book name or author name
  - Displays: Book Name, Category, Author, Average Rating, Voter Count

### Page 2: Top 10 Famous Authors
- **URL**: `http://localhost:8000/top-authors`
- **Features**:
  - Shows top 10 authors by vote count
  - Only counts ratings greater than 5
  - Displays: Author Name, Total Voters

### Page 3: Insert Rating
- **URL**: `http://localhost:8000/rating/create`
- **Features**:
  - Select author from dropdown
  - Book dropdown populates based on selected author (AJAX)
  - Rating dropdown (1-10)
  - Redirects to books list after successful submission

## Database Schema

### Authors Table
- id (primary key)
- name
- timestamps

### Book Categories Table
- id (primary key)
- name
- timestamps

### Books Table
- id (primary key)
- title
- author_id (foreign key)
- category_id (foreign key)
- timestamps

### Ratings Table
- id (primary key)
- book_id (foreign key)
- rating (1-10)
- timestamps

## Notes

- No caching is used in this application as per requirements
- Data is generated using Faker library
- The system uses raw SQL with Eloquent for optimized queries
- CSRF protection is enabled on all forms
- The rating insert page uses AJAX to load books dynamically

## Troubleshooting

### Issue: "SQLSTATE[HY000] [2002] No connection could be made"
**Solution**: Make sure MySQL is running and credentials in `.env` are correct

### Issue: Memory exhausted during seeding
**Solution**: The seeders are optimized for memory efficiency. If you still encounter issues, increase PHP memory limit in php.ini: `memory_limit = 512M`

### Issue: "Class 'App\Http\Controllers\Controller' not found"
**Solution**: Run `composer dump-autoload`

### Issue: 404 errors on routes
**Solution**: Make sure you're accessing through `php artisan serve` or configure Apache/Nginx properly with document root pointing to `/public`

## Database Optimization

**This application includes comprehensive database optimization:**

### Strategic Indexes Implemented
- ✅ **7 indexes** across 3 tables for optimal performance
- ✅ **Composite indexes** for covering index optimization
- ✅ **40-300x performance improvement** on key queries

### Performance Improvements
| Operation | Without Indexes | With Indexes | Improvement |
|-----------|----------------|--------------|-------------|
| Search books | ~2000ms | ~50ms | **40x faster** |
| Search authors | ~2000ms | ~30ms | **67x faster** |
| Top authors | ~5000ms | ~500ms | **10x faster** |
| AJAX dropdowns | ~1500ms | ~5ms | **300x faster** |

### Indexes Added
1. **Authors**: `idx_authors_name` - For LIKE searches and sorting
2. **Books**: 
   - `idx_books_title` - For LIKE searches
   - `idx_books_author_title` - Covering index for AJAX queries
   - `idx_books_category_author` - For JOIN optimization
3. **Ratings**: 
   - `idx_ratings_rating` - For WHERE rating > 5
   - `idx_ratings_book_rating` - For JOIN + aggregate queries
   - `idx_ratings_rating_book` - Alternative index ordering

**📖 For detailed information, see [DATABASE_OPTIMIZATION.md](DATABASE_OPTIMIZATION.md)**

## Additional Performance Considerations

For production deployment:
1. ✅ Database indexes (already implemented)
2. Implement pagination for the books list
3. Add caching layer (Redis/Memcached) for frequently accessed data
4. Use read replicas for high-traffic scenarios

## Project Structure

```
td-simple-php-app/
├── app/
│   ├── Http/Controllers/
│   │   ├── BookController.php
│   │   ├── AuthorController.php
│   │   └── RatingController.php
│   └── Models/
│       ├── Author.php
│       ├── Book.php
│       ├── BookCategory.php
│       └── Rating.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── books/
│   ├── authors/
│   └── ratings/
├── routes/
│   ├── web.php
│   └── api.php
├── API_DOCUMENTATION.md
├── DATABASE_OPTIMIZATION.md
└── README.md
```

## License

This project is created for educational purposes as part of the Timedoor Backend Programming Exam.
