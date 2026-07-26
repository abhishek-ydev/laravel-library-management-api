<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BorrowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BorrowController extends Controller
{
    public function __construct(
        protected BorrowService $borrowService
    ) {}

    /**
     * Borrow a book (Member only).
     *
     * Creates a new borrow record with a 14-day due date.
     * Validates that the book has available copies.
     */
    public function borrow(Request $request, int $bookId): JsonResponse
    {
        $record = $this->borrowService->borrowBook(
            $request->user()->id,
            $bookId
        );

        return response()->json([
            'message' => 'Book borrowed successfully. Due date: ' . $record->due_at->toDateString(),
            'data' => $record,
        ], 201);
    }

    /**
     * Return a borrowed book (Member, own record only).
     *
     * Validates ownership and updates the borrow record.
     */
    public function return(Request $request, int $borrowId): JsonResponse
    {
        $record = $this->borrowService->returnBook(
            $request->user()->id,
            $borrowId
        );

        return response()->json([
            'message' => 'Book returned successfully.',
            'data' => $record,
        ]);
    }

    /**
     * Get the authenticated user's borrow history.
     */
    public function myBorrows(Request $request): JsonResponse
    {
        $records = $this->borrowService->getUserBorrows($request->user()->id);

        return response()->json([
            'data' => $records,
        ]);
    }

    /**
     * Get all borrow records (Admin only).
     *
     * Query parameters:
     * - status: filter by borrow status (active, returned, overdue)
     */
    public function allBorrows(Request $request): JsonResponse
    {
        $filters = $request->only(['status']);
        $records = $this->borrowService->getAllBorrows($filters);

        return response()->json([
            'data' => $records,
        ]);
    }
}
