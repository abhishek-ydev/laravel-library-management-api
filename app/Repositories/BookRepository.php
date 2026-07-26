<?php

namespace App\Repositories;

use App\Models\Book;
use App\Repositories\Contracts\BookRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class BookRepository implements BookRepositoryInterface
{
    /**
     * Get all books, optionally filtered by search term and category.
     *
     * Supports filters:
     * - 'search': searches title and author fields (case-insensitive LIKE)
     * - 'category': exact match on category field
     */
    public function all(array $filters = []): Collection
    {
        $query = Book::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        return $query->orderBy('title')->get();
    }

    /**
     * Find a book by its ID.
     */
    public function find(int $id): ?Book
    {
        return Book::find($id);
    }

    /**
     * Create a new book.
     */
    public function create(array $data): Book
    {
        return Book::create($data);
    }

    /**
     * Update an existing book.
     */
    public function update(Book $book, array $data): Book
    {
        $book->update($data);
        return $book->fresh();
    }

    /**
     * Delete a book.
     */
    public function delete(Book $book): bool
    {
        return $book->delete();
    }
}
