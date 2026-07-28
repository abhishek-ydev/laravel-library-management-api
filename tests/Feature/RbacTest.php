<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_book()
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/books', [
            'title' => 'Test Book',
            'author' => 'Test Author',
            'category' => 'Fiction',
            'total_quantity' => 5,
            'available_quantity' => 5,
        ]);

        $response->assertStatus(201);
    }

    public function test_member_cannot_create_a_book()
    {
        $member = User::factory()->create(['role' => 'member']);

        $response = $this->actingAs($member, 'sanctum')->postJson('/api/books', [
            'title' => 'Test Book',
            'author' => 'Test Author',
            'category' => 'Fiction',
            'total_quantity' => 5,
            'available_quantity' => 5,
        ]);

        $response->assertStatus(403);
    }

    public function test_member_cannot_view_all_borrow_records()
    {
        $member = User::factory()->create(['role' => 'member']);

        $response = $this->actingAs($member, 'sanctum')->getJson('/api/admin/borrows');

        $response->assertStatus(403);
    }
}
