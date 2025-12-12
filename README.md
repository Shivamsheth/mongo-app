# Laravel 12 + MongoDB Project

This is a Laravel 12 project configured to work with MongoDB.

## Prerequisites

1. **PHP 8.3+** with the MongoDB extension installed
2. **Composer** installed
3. **MongoDB** server running (local or remote)

## MongoDB PHP Extension Installation

### Windows (PHP 8.3)

1. Download the MongoDB PHP extension DLL from [PECL](https://pecl.php.net/package/mongodb) or [Windows DLLs](https://windows.php.net/downloads/pecl/releases/mongodb/)
2. Download the correct DLL for your PHP version (TS or NTS, x64)
3. Copy `php_mongodb.dll` to your PHP `ext` directory
4. Edit `php.ini` and add: `extension=mongodb`
5. Restart your web server

### Linux (Ubuntu/Debian)

```bash
sudo apt-get install php8.3-mongodb
sudo service php8.3-fpm restart
```

### macOS

```bash
pecl install mongodb
```

## Configuration

1. Copy `.env.example` to `.env` (if not already done):
   ```bash
   cp .env.example .env
   ```

2. Update your `.env` file with MongoDB configuration (use either host/port or a single connection string):
   ```env
   DB_CONNECTION=mongodb

   # Option A: single connection string (Atlas/remote/local)
   # MONGODB_URI=mongodb+srv://user:pass@cluster0.abcd123.mongodb.net/mydb?retryWrites=true&w=majority

   # Option B: host/port
   MONGODB_HOST=127.0.0.1
   MONGODB_PORT=27017
   MONGODB_DATABASE=laravel
   MONGODB_USERNAME=
   MONGODB_PASSWORD=
   MONGODB_AUTHENTICATION_DATABASE=admin
   ```

3. Generate application key (if not already done):
   ```bash
   php artisan key:generate
   ```

## Usage Example

The project includes a `Post` model configured to use MongoDB. You can use it like any Laravel Eloquent model:

```php
use App\Models\Post;

// Create a post
$post = Post::create([
    'title' => 'My First Post',
    'content' => 'This is the content',
    'author' => 'John Doe',
]);

// Retrieve posts
$posts = Post::all();

// Find a post
$post = Post::find($id);

// Update a post
$post->update(['title' => 'Updated Title']);

// Delete a post
$post->delete();
```

## Running the Application

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Notes

- The `jenssegers/mongodb` package is installed but is abandoned. Consider migrating to `mongodb/laravel-mongodb` in the future.
- Make sure MongoDB is running before starting the Laravel application.
- MongoDB doesn't use migrations like SQL databases. Collections are created automatically when you insert data.
