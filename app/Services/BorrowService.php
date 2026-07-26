<?php

namespace App\Services;

use App\Models\BorrowRecord;
use App\Repositories\Contracts\BookRepositoryInterface;
use App\Repositories\Contracts\BorrowRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowService
{
    public function __construct(
        protected BorrowRepositoryInterface $borrowRepository,
        protected BookRepositoryInterface $bookRepository
    ) {}

    /**
     * Borrow a book for a user.
     *
     * Business rules:
     * - Book must exist
     * - Book must have available_quantity > 0
     * - Decrements available_quantity by 1
     * - Sets book status to 'unavailable' if quantity reaches 0
     * - Creates BorrowRecord with due_at = now + 14 days
     *
     * @throws ValidationException if book is unavailable
     */
    public function borrowBook(int $userId, int $bookId): BorrowRecord
    {
        return DB::transaction(function () use ($userId, $bookId) {
            // Lock the book row to prevent race conditions
            $book = \App\Models\Book::lockForUpdate()->find($bookId);

            if (!$book) {
                abort(404, 'Book not found.');
            }

            if ($book->available_quantity <= 0) {
                throw ValidationException::withMessages([
                    'book' => ['This book is currently unavailable. All copies have been borrowed.'],
                ]);
            }

            // Decrement available quantity
            $newAvailableQuantity = $book->available_quantity - 1;
            $this->bookRepository->update($book, [
                'available_quantity' => $newAvailableQuantity,
                'status' => $newAvailableQuantity > 0 ? 'available' : 'unavailable',
            ]);

            // Create the borrow record
            $record = $this->borrowRepository->create([
                'user_id' => $userId,
                'book_id' => $bookId,
                'borrowed_at' => Carbon::now(),
                'due_at' => Carbon::now()->addDays(14),
                'status' => 'active',
            ]);

            return $record->load(['user', 'book']);
        });
    }

    /**
     * Return a borrowed book.
     *
     * Business rules:
     * - BorrowRecord must exist and belong to the authenticated user
     * - BorrowRecord status must be 'active' or 'overdue' (not already returned)
     * - Increments available_quantity by 1
     * - Sets book status to 'available'
     * - Sets returned_at to now, status to 'returned'
     */
    public function returnBook(int $userId, int $borrowId): BorrowRecord
    {
        return DB::transaction(function () use ($userId, $borrowId) {
            $record = $this->borrowRepository->find($borrowId);

            if (!$record) {
                abort(404, 'Borrow record not found.');
            }

            if ($record->user_id !== $userId) {
                abort(403, 'You can only return books that you borrowed.');
            }

            if ($record->status === 'returned') {
                throw ValidationException::withMessages([
                    'borrow' => ['This book has already been returned.'],
                ]);
            }

            // Increment available quantity
            $book = \App\Models\Book::lockForUpdate()->find($record->book_id);
            $this->bookRepository->update($book, [
                'available_quantity' => $book->available_quantity + 1,
                'status' => 'available',
            ]);

            // Update borrow record
            return $this->borrowRepository->update($record, [
                'returned_at' => Carbon::now(),
                'status' => 'returned',
            ]);
        });
    }

    /**
     * Get borrow history for a specific user.
     */
    public function getUserBorrows(int $userId): Collection
    {
        return $this->borrowRepository->findByUser($userId);
    }

    /**
     * Get all borrow records (admin), optionally filtered by status.
     */
    public function getAllBorrows(array $filters = []): Collection
    {
        return $this->borrowRepository->findAll($filters);
    }

    /**
     * Mark all overdue borrow records.
     *
     * Finds active records where due_at has passed and updates
     * their status to 'overdue'.
     *
     * @return int Number of records marked as overdue
     */
    public function markOverdue(): int
    {
        $overdueRecords = $this->borrowRepository->getOverdueRecords();

        foreach ($overdueRecords as $record) {
            $this->borrowRepository->update($record, [
                'status' => 'overdue',
            ]);
        }

        return $overdueRecords->count();
    }
}
