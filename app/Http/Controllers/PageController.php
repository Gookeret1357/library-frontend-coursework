<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Book;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Serves the server-rendered (Blade) pages of the library frontend.
 * Unlike the API controllers, this one talks to Eloquent directly and
 * returns HTML views — this is the "Blade + Controller" rendering path.
 */
final class PageController extends Controller
{
    /** Dashboard with library statistics. */
    public function dashboard(): View
    {
        $today = now()->toDateString();

        $stats = [
            'books'        => Book::count(),
            'available'    => Book::available()->count(),
            'readers'      => User::where('role', UserRole::Reader)->count(),
            'activeLoans'  => Loan::where('status', 'active')->count(),
            'reservations' => Reservation::where('status', 'active')->count(),
            'overdue'      => Loan::where('status', 'overdue')
                ->orWhere(fn ($q) => $q->where('status', 'active')->whereDate('due_date', '<', $today))
                ->count(),
        ];

        // Latest 6 loans for the "recent activity" table
        $recentLoans = Loan::with(['user', 'book'])->latest()->take(6)->get();

        // Top categories by number of books (for the simple bar chart)
        $popularCategories = Category::withCount('books')
            ->orderByDesc('books_count')
            ->take(6)
            ->get();

        return view('pages.dashboard', compact('stats', 'recentLoans', 'popularCategories'));
    }

    /** Book catalog with server-side category / availability filters. */
    public function catalog(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

        $query = Book::with(['category', 'authors']);

        // Filter by category: /catalog?category=3
        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        // Filter "only available": /catalog?available=1
        if ($request->boolean('available')) {
            $query->available();
        }

        $books = $query->latest()->get();

        return view('pages.catalog', [
            'books'            => $books,
            'categories'       => $categories,
            'selectedCategory' => $request->integer('category'),
            'onlyAvailable'    => $request->boolean('available'),
        ]);
    }

    /** Single book details page (route-model binding resolves {book}). */
    public function book(Book $book): View
    {
        $book->load(['category', 'authors']);

        $related = Book::with('authors')
            ->where('category_id', $book->category_id)
            ->whereKeyNot($book->id)
            ->take(3)
            ->get();

        return view('pages.book', compact('book', 'related'));
    }

    /** Readers list (users whose role is "reader"). */
    public function readers(): View
    {
        $readers = User::where('role', UserRole::Reader)
            ->orderBy('name')
            ->get();

        // Active loans per reader, fetched in a single grouped query (no N+1)
        $activeLoanCounts = Loan::where('status', 'active')
            ->selectRaw('user_id, COUNT(*) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        return view('pages.readers', compact('readers', 'activeLoanCounts'));
    }

    /** Loan (borrowing) history. */
    public function loans(): View
    {
        $loans = Loan::with(['user', 'book'])->latest('borrow_date')->get();

        return view('pages.loans', compact('loans'));
    }

    /** Reservations list. */
    public function reservations(): View
    {
        $reservations = Reservation::with(['user', 'book'])
            ->latest('reservation_date')
            ->get();

        return view('pages.reservations', compact('reservations'));
    }

    /** Reader registration form (submits to the API via fetch). */
    public function register(): View
    {
        return view('pages.register');
    }

    /** Login form (submits to the API via fetch). */
    public function login(): View
    {
        return view('pages.login');
    }
}
