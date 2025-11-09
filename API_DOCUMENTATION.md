# API Documentation

## Overview

This document provides comprehensive documentation for all available API endpoints in the TD Simple PHP Application. The application is built with Laravel and provides endpoints for managing books, authors, and ratings.

**Base URL:** `http://localhost:8000`

---

## Table of Contents

- [Books API](#books-api)
- [Authors API](#authors-api)
- [Ratings API](#ratings-api)
- [Response Format](#response-format)
- [Error Handling](#error-handling)

---

## Books API

### List Books

Retrieves a paginated list of books with optional search filtering. Books are sorted by average rating in descending order.

**Endpoint:** `GET /`

**Query Parameters:**

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `limit` | integer | No | 10 | Maximum number of books to return |
| `search` | string | No | "" | Search term to filter books by title or author name |

**Example Request:**

```http
GET /?limit=20&search=Harry HTTP/1.1
Host: localhost:8000
```

**Example Response:**

Returns an HTML view with the following data structure:

```php
[
    'books' => [
        [
            'id' => 1,
            'title' => 'Book Title',
            'author_name' => 'Author Name',
            'category_name' => 'Category Name',
            'average_rating' => 8.5,
            'voter_count' => 42
        ],
        // ... more books
    ],
    'limit' => 20,
    'search' => 'Harry'
]
```

**Notes:**
- Uses optimized database indexes: `idx_books_author_title`, `idx_ratings_book_rating`, `idx_books_title`, `idx_authors_name`
- Average rating is calculated from all ratings for each book
- Books with no ratings show `average_rating: 0`

---

### Get Books by Author

Retrieves all books written by a specific author. This endpoint returns JSON and is commonly used for AJAX requests.

**Endpoint:** `GET /books/by-author/{authorId}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `authorId` | integer | Yes | The ID of the author |

**Example Request:**

```http
GET /books/by-author/5 HTTP/1.1
Host: localhost:8000
Accept: application/json
```

**Example Response:**

```json
[
    {
        "id": 1,
        "title": "Book Title 1"
    },
    {
        "id": 2,
        "title": "Book Title 2"
    }
]
```

**Response Codes:**

| Code | Description |
|------|-------------|
| 200 | Success - Returns array of books |
| 404 | Author not found |

**Notes:**
- Books are ordered alphabetically by title
- Uses optimized index: `idx_books_author_title`

---

## Authors API

### Get Top Authors

Retrieves the top 10 most famous authors based on the number of ratings (with rating > 5) their books have received.

**Endpoint:** `GET /top-authors`

**Query Parameters:** None

**Example Request:**

```http
GET /top-authors HTTP/1.1
Host: localhost:8000
```

**Example Response:**

Returns an HTML view with the following data structure:

```php
[
    'authors' => [
        [
            'id' => 1,
            'name' => 'Author Name',
            'voter_count' => 150
        ],
        // ... up to 10 authors
    ]
]
```

**Notes:**
- Only counts ratings where `rating > 5`
- Authors are sorted by voter count in descending order
- Limited to top 10 authors
- Uses optimized indexes: `idx_ratings_rating_book`, `idx_books_author_title`

---

## Ratings API

### Show Rating Form

Displays a form for creating a new book rating.

**Endpoint:** `GET /rating/create`

**Query Parameters:** None

**Example Request:**

```http
GET /rating/create HTTP/1.1
Host: localhost:8000
```

**Example Response:**

Returns an HTML view with the following data structure:

```php
[
    'authors' => [
        [
            'id' => 1,
            'name' => 'Author Name'
        ],
        // ... more authors
    ]
]
```

**Notes:**
- Authors are sorted alphabetically by name
- Uses optimized index: `idx_authors_name`

---

### Submit Rating

Creates a new rating for a book.

**Endpoint:** `POST /rating`

**Content-Type:** `application/x-www-form-urlencoded` or `multipart/form-data`

**Request Body Parameters:**

| Parameter | Type | Required | Constraints | Description |
|-----------|------|----------|-------------|-------------|
| `author_id` | integer | Yes | Must exist in authors table | The ID of the author |
| `book_id` | integer | Yes | Must exist in books table | The ID of the book to rate |
| `rating` | integer | Yes | Between 1 and 10 | The rating value |
| `_token` | string | Yes | Valid CSRF token | Laravel CSRF protection token |

**Example Request:**

```http
POST /rating HTTP/1.1
Host: localhost:8000
Content-Type: application/x-www-form-urlencoded

author_id=5&book_id=12&rating=9&_token=your-csrf-token
```

**Success Response:**

```
HTTP/1.1 302 Found
Location: /?success=1
```

Redirects to the books list page with a success message: "Rating submitted successfully!"

**Validation Errors:**

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "rating": [
            "The rating must be between 1 and 10."
        ]
    }
}
```

**Response Codes:**

| Code | Description |
|------|-------------|
| 302 | Success - Redirects to books list |
| 422 | Validation Error - Invalid input data |

---

## Response Format

### HTML Responses

Most endpoints return HTML views rendered with Blade templates. These are intended for browser consumption.

### JSON Responses

The `/books/by-author/{authorId}` endpoint returns JSON:

```json
[
    {
        "id": integer,
        "title": string
    }
]
```

### Error Responses

Validation errors return HTTP 422 with JSON:

```json
{
    "message": string,
    "errors": {
        "field_name": [
            "Error message"
        ]
    }
}
```

---

## Error Handling

### Common Error Codes

| Code | Meaning | Description |
|------|---------|-------------|
| 200 | OK | Request successful |
| 302 | Found | Redirect (typically after successful form submission) |
| 404 | Not Found | Resource doesn't exist |
| 422 | Unprocessable Entity | Validation failed |
| 500 | Internal Server Error | Server error occurred |

### Validation Rules

#### Rating Validation

- `author_id`: Required, must exist in the authors table
- `book_id`: Required, must exist in the books table  
- `rating`: Required, integer, must be between 1 and 10 (inclusive)

---

## Database Optimization

This API is optimized with strategic database indexes:

- `idx_books_author_title` - Composite index for book queries by author and title
- `idx_ratings_book_rating` - Composite index for rating queries
- `idx_ratings_rating_book` - Composite index optimized for filtering by rating value
- `idx_books_title` - Index for book title searches
- `idx_authors_name` - Index for author name searches and sorting

These indexes significantly improve query performance, especially for:
- Book searches with author filtering
- Average rating calculations
- Top authors queries
- Rating submissions

---

## Examples

### Example 1: Search for Books

```bash
# Search for books containing "Harry" in title or author name
curl "http://localhost:8000/?search=Harry&limit=5"
```

### Example 2: Get Books by Author (AJAX)

```javascript
// JavaScript/jQuery example
fetch('/books/by-author/5')
    .then(response => response.json())
    .then(books => {
        console.log(books);
        // [{"id": 1, "title": "Book Title"}, ...]
    });
```

### Example 3: Submit a Rating

```bash
# Using curl (remember to get CSRF token first)
curl -X POST http://localhost:8000/rating \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "author_id=5&book_id=12&rating=9&_token=your-csrf-token"
```

### Example 4: View Top Authors

```bash
curl http://localhost:8000/top-authors
```

---

## Rate Limiting

Currently, no rate limiting is implemented. Consider adding rate limiting middleware for production deployments.

---

## Authentication

Currently, the API endpoints are publicly accessible and do not require authentication. The `/api/user` endpoint in `routes/api.php` requires Sanctum authentication but is not currently used by the application.

---

## CORS

Cross-Origin Resource Sharing (CORS) is configured through Laravel's default CORS middleware. Adjust settings in `config/cors.php` if needed for production deployments.

---

## Version

**API Version:** 1.0  
**Last Updated:** 2024-01-01

---

## Support

For issues or questions about the API, please refer to the project repository or contact the development team.
