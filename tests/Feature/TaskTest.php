<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/tasks')->assertRedirect('/login');
    }

    public function test_user_sees_only_own_tasks_in_index(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $mine = Task::factory()->for($user)->create(['title' => 'Tugas milik saya']);
        $theirs = Task::factory()->for($other)->create(['title' => 'Tugas milik orang']);

        $this->actingAs($user)
            ->get('/tasks')
            ->assertOk()
            ->assertSee('Tugas milik saya')
            ->assertDontSee('Tugas milik orang');
    }

    public function test_user_can_create_task(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/tasks', [
            'title' => 'Belajar testing',
            'status' => 'pending',
        ]);

        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'title' => 'Belajar testing',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_update_own_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create();

        $this->actingAs($user)->put("/tasks/{$task->id}", [
            'title' => 'Judul baru',
            'status' => 'done',
        ])->assertRedirect('/tasks');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Judul baru',
            'status' => 'done',
        ]);
    }

    public function test_user_can_delete_own_task(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->for($user)->create();

        $this->actingAs($user)
            ->delete("/tasks/{$task->id}")
            ->assertRedirect('/tasks');

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_create_fails_without_title(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/tasks', ['status' => 'pending'])
            ->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tasks', 0);
    }
}
