<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web (Blade) routes — the server-rendered frontend
|--------------------------------------------------------------------------
| These return HTML pages. The JSON API lives separately in routes/api.php.
*/

Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');

Route::get('/catalog', [PageController::class, 'catalog'])->name('catalog');
Route::get('/books/{book}', [PageController::class, 'book'])->name('books.show');

Route::get('/readers', [PageController::class, 'readers'])->name('readers');
Route::get('/loans', [PageController::class, 'loans'])->name('loans');
Route::get('/reservations', [PageController::class, 'reservations'])->name('reservations');

// Auth pages. Keeping the name "login" satisfies Laravel's auth redirect,
// but now it shows a friendly page instead of a raw JSON 401.
Route::get('/register', [PageController::class, 'register'])->name('register');
Route::get('/login', [PageController::class, 'login'])->name('login');
