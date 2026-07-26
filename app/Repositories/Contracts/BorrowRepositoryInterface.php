<?php

namespace App\Repositories\Contracts;

use App\Models\BorrowRecord;
use Illuminate\Database\Eloquent\Collection;

interface BorrowRepositoryInterface
{
    /**
     * Find a borrow record by its ID.
     */
    public function find(int $id): ?BorrowRecord;

    /**
     * Create a new borrow record.
     */
    public function create(array $data): BorrowRecord;

    /**
     * Update an existing borrow record.
     */
    public function update(BorrowRecord $record, array $data): BorrowRecord;

    /**
     * Get all borrow records for a specific user.
     */
    public function findByUser(int $userId): Collection;

    /**
     * Get all borrow records, optionally filtered by status.
     */
    public function findAll(array $filters = []): Collection;

    /**
     * Get all active borrow records that are past their due date.
     */
    public function getOverdueRecords(): Collection;
}
