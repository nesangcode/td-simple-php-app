# Quick Start Guide

## Prerequisites
- PHP 8.2+
- Composer
- MySQL

## Installation (5 Steps)

### 1. Clone & Install
```bash
git clone https://github.com/nesangcode/td-simple-php-app.git
cd td-simple-php-app
composer install
```

### 2. Configure Environment
```bash
copy .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
DB_DATABASE=bookstore_rating
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Create Database
```bash
mysql -u root -p -e "CREATE DATABASE bookstore_rating"
```

### 4. Migrate & Seed
```bash
php artisan migrate
php artisan db:seed
```
*Seeding takes ~42 seconds to generate 600,000+ records*

### 5. Run Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

## Pages

- **Books List**: `http://localhost:8000/` - View & filter books by rating
- **Top Authors**: `http://localhost:8000/top-authors` - Top 10 authors by votes
- **Add Rating**: `http://localhost:8000/rating/create` - Submit new ratings

## Features

✅ 1,000 authors  
✅ 3,000 categories  
✅ 100,000 books  
✅ 500,000 ratings  
✅ Search & filter functionality  
✅ AJAX cascading dropdowns  
✅ No caching (real-time queries)

---

**Full documentation**: See [README.md](README.md)
