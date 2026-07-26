<?php

namespace App\Services;

use App\Models\Book;
use App\Repositories\Contracts\BookRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class BookService
{
    public function __construct(
        protected BookRepositoryInterface $bookRepository
    ) {}

    /**
     * Get all books with optional search and category filters.
     */
    public function getAllBooks(array $filters = []): Collection
    {
        return $this->bookRepository->all($filters);
    }

    /**
     * Find a book by ID or throw a 404.
     */
    public function findBook(int $id): Book
    {
        $book = $this->bookRepository->find($id);

        if (!$book) {
            abort(404, 'Book not found.');
        }

        return $book;
    }

    /**
     * Create a new book.
     *
     * Automatically sets status based on available_quantity.
     */
    public function createBook(array $data): Book
    {
        $data['status'] = ($data['available_quantity'] ?? 0) > 0 ? 'available' : 'unavailable';

        return $this->bookRepository->create($data);
    }

    /**
     * Update an existing book.
     *
     * Recalculates status based on the resulting available_quantity.
     */
    public function updateBook(int $id, array $data): Book
    {
        $book = $this->findBook($id);

        // Determine the effective available_quantity after update
        $availableQuantity = $data['available_quantity'] ?? $book->available_quantity;
        $data['status'] = $availableQuantity > 0 ? 'available' : 'unavailable';

        return $this->bookRepository->update($book, $data);
    }

    /**
     * Delete a book.
     */
    public function deleteBook(int $id): bool
    {
        $book = $this->findBook($id);

        return $this->bookRepository->delete($book);
    }
}
