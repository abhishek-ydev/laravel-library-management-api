<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Services\BookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(
        protected BookService $bookService
    ) {}

    /**
     * List all books with optional search and category filters.
     *
     * Query parameters:
     * - search: searches title and author
     * - category: filters by exact category match
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'category']);
        $books = $this->bookService->getAllBooks($filters);

        return response()->json([
            'data' => $books,
        ]);
    }

    /**
     * Create a new book (Admin only).
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = $this->bookService->createBook($request->validated());

        return response()->json([
            'message' => 'Book created successfully.',
            'data' => $book,
        ], 201);
    }

    /**
     * Update an existing book (Admin only).
     */
    public function update(UpdateBookRequest $request, int $id): JsonResponse
    {
        $book = $this->bookService->updateBook($id, $request->validated());

        return response()->json([
            'message' => 'Book updated successfully.',
            'data' => $book,
        ]);
    }

    /**
     * Delete a book (Admin only).
     */
    public function destroy(int $id): JsonResponse
    {
        $this->bookService->deleteBook($id);

        return response()->json([
            'message' => 'Book deleted successfully.',
        ]);
    }
}
