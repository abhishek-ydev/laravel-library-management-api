<?php

namespace App\Repositories\Contracts;

use App\Models\Book;
use Illuminate\Database\Eloquent\Collection;

interface BookRepositoryInterface
{
    /**
     * Get all books, optionally filtered by search term and category.
     */
    public function all(array $filters = []): Collection;

    /**
     * Find a book by its ID.
     */
    public function find(int $id): ?Book;

    /**
     * Create a new book.
     */
    public function create(array $data): Book;

    /**
     * Update an existing book.
     */
    public function update(Book $book, array $data): Book;

    /**
     * Delete a book.
     */
    public function delete(Book $book): bool;
}
