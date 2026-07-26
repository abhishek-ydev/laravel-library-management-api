<?php

namespace App\Repositories;

use App\Models\BorrowRecord;
use App\Repositories\Contracts\BorrowRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class BorrowRepository implements BorrowRepositoryInterface
{
    /**
     * Find a borrow record by its ID.
     */
    public function find(int $id): ?BorrowRecord
    {
        return BorrowRecord::with(['user', 'book'])->find($id);
    }

    /**
     * Create a new borrow record.
     */
    public function create(array $data): BorrowRecord
    {
        return BorrowRecord::create($data);
    }

    /**
     * Update an existing borrow record.
     */
    public function update(BorrowRecord $record, array $data): BorrowRecord
    {
        $record->update($data);
        return $record->fresh(['user', 'book']);
    }

    /**
     * Get all borrow records for a specific user.
     */
    public function findByUser(int $userId): Collection
    {
        return BorrowRecord::with(['book'])
            ->where('user_id', $userId)
            ->orderByDesc('borrowed_at')
            ->get();
    }

    /**
     * Get all borrow records, optionally filtered by status.
     *
     * Supports filters:
     * - 'status': exact match on status field (active, returned, overdue)
     */
    public function findAll(array $filters = []): Collection
    {
        $query = BorrowRecord::with(['user', 'book']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderByDesc('borrowed_at')->get();
    }

    /**
     * Get all active borrow records that are past their due date.
     */
    public function getOverdueRecords(): Collection
    {
        return BorrowRecord::where('status', 'active')
            ->where('due_at', '<', Carbon::now())
            ->get();
    }
}
