<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskFilterToggleTest extends TestCase
{
    use RefreshDatabase;

    public function test_filter_returns_only_requested_status(): void
    {
        $user = User::factory()->create();
        Task::factory()->for($user)->done()->create(['title' => 'Sudah beres']);
        Task::factory()->for($user)->pending()->create(['title' => 'Masih nunggu']);

        $this->actingAs($user)
            ->get('/tasks?status=done')
            ->assertOk()
            ->assertSee('Sudah beres')
            ->assertDontSee('Masih nunggu');
    }

    public function test_toggle_switches_between_pending_and_done(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->pending()->create();

        $this->actingAs($user)->patch("/tasks/{$task->id}/toggle");
        $this->assertSame('done', $task->fresh()->status);

        $this->actingAs($user)->patch("/tasks/{$task->id}/toggle");
        $this->assertSame('pending', $task->fresh()->status);
    }

    public function test_index_is_paginated_to_ten_per_page(): void
    {
        $user = User::factory()->create();
        Task::factory()->for($user)->count(12)->create();

        $response = $this->actingAs($user)->get('/tasks');

        $response->assertOk();
        $this->assertCount(10, $response->viewData('tasks'));
    }
}
