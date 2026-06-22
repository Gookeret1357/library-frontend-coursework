<?php

use App\Models\Book;
use App\Orchid\Screens\BookEditScreen;
use App\Orchid\Screens\BookListScreen;
use App\Orchid\Screens\AuthorEditScreen;
use App\Orchid\Screens\AuthorListScreen;
use App\Orchid\Screens\CategoryEditScreen;
use App\Orchid\Screens\CategoryListScreen;
use Illuminate\Support\Facades\Route;
use Tabuna\Breadcrumbs\Trail;

// Главная страница
Route::get('/', function () {
    return redirect()->route('book.list');
})->name('platform.main');

// Маршрут профиля
Route::screen('profile', \App\Orchid\Screens\ProfileScreen::class)
    ->name('platform.profile');

// Книги
Route::screen('book/create', BookEditScreen::class)
    ->name('book.create')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Создать книгу'));

Route::screen('book/{book}/edit', BookEditScreen::class)
    ->name('book.edit')
    ->breadcrumbs(fn (Trail $trail, Book $book) => $trail
        ->push('Книги', route('book.list'))
        ->push($book->title));

Route::screen('book', BookListScreen::class)
    ->name('book.list')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Книги'));

// Авторы
Route::screen('author/create', AuthorEditScreen::class)
    ->name('author.create')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Создать автора'));

Route::screen('author/{author}/edit', AuthorEditScreen::class)
    ->name('author.edit')
    ->breadcrumbs(fn (Trail $trail, $author) => $trail
        ->push('Авторы', route('author.list'))
        ->push($author->full_name));

Route::screen('author', AuthorListScreen::class)
    ->name('author.list')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Авторы'));

// Категории
Route::screen('category/create', CategoryEditScreen::class)
    ->name('category.create')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Создать категорию'));

Route::screen('category/{category}/edit', CategoryEditScreen::class)
    ->name('category.edit')
    ->breadcrumbs(fn (Trail $trail, $category) => $trail
        ->push('Категории', route('category.list'))
        ->push($category->name));

Route::screen('category', CategoryListScreen::class)
    ->name('category.list')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Категории'));

// Бронирования
Route::screen('reservation', \App\Orchid\Screens\ReservationListScreen::class)
    ->name('reservation.list')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Бронирования'));

// Выдачи книг
Route::screen('borrowing', \App\Orchid\Screens\BorrowingListScreen::class)
    ->name('borrowing.list')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Выдачи книг'));

// Создание/редактирование бронирования
Route::screen('reservation/create', \App\Orchid\Screens\ReservationEditScreen::class)
    ->name('reservation.create')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Создать бронирование'));

Route::screen('reservation/{reservation}/edit', \App\Orchid\Screens\ReservationEditScreen::class)
    ->name('reservation.edit')
    ->breadcrumbs(fn (Trail $trail, $reservation) => $trail
        ->push('Бронирования', route('reservation.list'))
        ->push('Редактировать'));

// Создание/редактирование выдачи
Route::screen('borrowing/create', \App\Orchid\Screens\BorrowingEditScreen::class)
    ->name('borrowing.create')
    ->breadcrumbs(fn (Trail $trail) => $trail->push('Выдать книгу'));

Route::screen('borrowing/{borrowing}/edit', \App\Orchid\Screens\BorrowingEditScreen::class)
    ->name('borrowing.edit')
    ->breadcrumbs(fn (Trail $trail, $borrowing) => $trail
        ->push('Выдачи', route('borrowing.list'))
        ->push('Редактировать'));

// Главная страница с breadcrumbs
Breadcrumbs::for('platform.index', function (Trail $trail) {
    $trail->push('Главная', route('platform.main'));
});
