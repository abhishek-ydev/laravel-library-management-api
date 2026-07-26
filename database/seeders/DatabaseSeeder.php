<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BorrowRecord;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Creates:
     * - 1 admin user (admin@library.test / password)
     * - 2 member users (member1@library.test, member2@library.test / password)
     * - 10 books across 5 categories
     * - 3 sample borrow records (mix of active and returned)
     */
    public function run(): void
    {
        // ── Users ──────────────────────────────────────────
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@library.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $member1 = User::create([
            'name' => 'Alice Johnson',
            'email' => 'member1@library.test',
            'password' => 'password',
            'role' => 'member',
        ]);

        $member2 = User::create([
            'name' => 'Bob Williams',
            'email' => 'member2@library.test',
            'password' => 'password',
            'role' => 'member',
        ]);

        // ── Books ──────────────────────────────────────────
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'category' => 'Fiction',
                'total_quantity' => 5,
                'available_quantity' => 4,
                'status' => 'available',
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'category' => 'Fiction',
                'total_quantity' => 3,
                'available_quantity' => 3,
                'status' => 'available',
            ],
            [
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'category' => 'Science',
                'total_quantity' => 4,
                'available_quantity' => 3,
                'status' => 'available',
            ],
            [
                'title' => 'The Selfish Gene',
                'author' => 'Richard Dawkins',
                'category' => 'Science',
                'total_quantity' => 2,
                'available_quantity' => 2,
                'status' => 'available',
            ],
            [
                'title' => 'Sapiens: A Brief History of Humankind',
                'author' => 'Yuval Noah Harari',
                'category' => 'History',
                'total_quantity' => 6,
                'available_quantity' => 6,
                'status' => 'available',
            ],
            [
                'title' => 'Guns, Germs, and Steel',
                'author' => 'Jared Diamond',
                'category' => 'History',
                'total_quantity' => 3,
                'available_quantity' => 3,
                'status' => 'available',
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'category' => 'Technology',
                'total_quantity' => 4,
                'available_quantity' => 4,
                'status' => 'available',
            ],
            [
                'title' => 'Design Patterns',
                'author' => 'Gang of Four',
                'category' => 'Technology',
                'total_quantity' => 2,
                'available_quantity' => 2,
                'status' => 'available',
            ],
            [
                'title' => 'Meditations',
                'author' => 'Marcus Aurelius',
                'category' => 'Philosophy',
                'total_quantity' => 3,
                'available_quantity' => 3,
                'status' => 'available',
            ],
            [
                'title' => 'Beyond Good and Evil',
                'author' => 'Friedrich Nietzsche',
                'category' => 'Philosophy',
                'total_quantity' => 2,
                'available_quantity' => 2,
                'status' => 'available',
            ],
        ];

        foreach ($books as $bookData) {
            Book::create($bookData);
        }

        // ── Borrow Records ────────────────────────────────
        // Active borrow: Alice borrowed The Great Gatsby 5 days ago
        BorrowRecord::create([
            'user_id' => $member1->id,
            'book_id' => 1, // The Great Gatsby
            'borrowed_at' => Carbon::now()->subDays(5),
            'due_at' => Carbon::now()->addDays(9),
            'status' => 'active',
        ]);

        // Active borrow: Bob borrowed A Brief History of Time 10 days ago
        BorrowRecord::create([
            'user_id' => $member2->id,
            'book_id' => 3, // A Brief History of Time
            'borrowed_at' => Carbon::now()->subDays(10),
            'due_at' => Carbon::now()->addDays(4),
            'status' => 'active',
        ]);

        // Returned borrow: Alice borrowed and returned To Kill a Mockingbird
        BorrowRecord::create([
            'user_id' => $member1->id,
            'book_id' => 2, // To Kill a Mockingbird
            'borrowed_at' => Carbon::now()->subDays(20),
            'due_at' => Carbon::now()->subDays(6),
            'returned_at' => Carbon::now()->subDays(8),
            'status' => 'returned',
        ]);
    }
}
