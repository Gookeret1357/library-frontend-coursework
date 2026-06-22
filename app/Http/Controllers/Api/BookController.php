<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\BookData;
use App\Http\Controllers\Controller;
use App\Http\Resources\BookCollection;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class BookController extends Controller
{
    public function __construct(
        private BookService $bookService
    ) {}

    public function index(): BookCollection
    {
        return new BookCollection($this->bookService->getAll());
    }

    public function available(): BookCollection
    {
        return new BookCollection($this->bookService->getAvailable());
    }

    public function search(Request $request): BookCollection
    {
        return new BookCollection($this->bookService->search($request->get('q', '')));
    }

    public function store(BookData $data): BookResource
    {
        return new BookResource($this->bookService->create($data));
    }

    public function show(Book $book): BookResource
    {
        return new BookResource($book->load(['category', 'authors']));
    }

    public function update(Book $book, BookData $data): BookResource
    {
        return new BookResource($this->bookService->update($book, $data));
    }

    public function destroy(Book $book): JsonResponse
    {
        $this->bookService->delete($book);
        return response()->json(null, 204);
    }
}
