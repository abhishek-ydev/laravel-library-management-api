<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_borrow_an_available_book()
    {
        $member = User::factory()->create(['role' => 'member']);
        $book = Book::factory()->create(['available_quantity' => 2]);

        $response = $this->actingAs($member, 'sanctum')->postJson("/api/borrow/{$book->id}");

        $response->assertStatus(201);
        $this->assertEquals(1, $book->fresh()->available_quantity);
    }

    public function test_borrow_fails_when_no_copies_available()
    {
        $member = User::factory()->create(['role' => 'member']);
        $book = Book::factory()->create(['available_quantity' => 0]);

        $response = $this->actingAs($member, 'sanctum')->postJson("/api/borrow/{$book->id}");

        $response->assertStatus(422);
    }
}
