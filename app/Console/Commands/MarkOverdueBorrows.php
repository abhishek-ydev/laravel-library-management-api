<?php

namespace App\Console\Commands;

use App\Services\BorrowService;
use Illuminate\Console\Command;

class MarkOverdueBorrows extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'borrows:mark-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark active borrow records as overdue if their due date has passed';

    /**
     * Execute the console command.
     */
    public function handle(BorrowService $borrowService): int
    {
        $this->info('Checking for overdue borrow records...');

        $count = $borrowService->markOverdue();

        if ($count > 0) {
            $this->info("Marked {$count} borrow record(s) as overdue.");
        } else {
            $this->info('No overdue borrow records found.');
        }

        return Command::SUCCESS;
    }
}
