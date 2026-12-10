<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $intruder;

    private Task $task;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create();
        $this->intruder = User::factory()->create();
        $this->task = Task::factory()->for($this->owner)->create([
            'title' => 'Judul asli',
            'status' => 'pending',
        ]);
    }

    public function test_other_user_cannot_view_task(): void
    {
        $this->actingAs($this->intruder)
            ->get("/tasks/{$this->task->id}")
            ->assertForbidden();
    }

    public function test_other_user_cannot_open_edit_form(): void
    {
        $this->actingAs($this->intruder)
            ->get("/tasks/{$this->task->id}/edit")
            ->assertForbidden();
    }

    public function test_other_user_cannot_update_task(): void
    {
        $this->actingAs($this->intruder)
            ->put("/tasks/{$this->task->id}", [
                'title' => 'Dibajak',
                'status' => 'done',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $this->task->id,
            'title' => 'Judul asli',
        ]);
    }

    public function test_other_user_cannot_delete_task(): void
    {
        $this->actingAs($this->intruder)
            ->delete("/tasks/{$this->task->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id' => $this->task->id]);
    }

    public function test_other_user_cannot_toggle_task(): void
    {
        $this->actingAs($this->intruder)
            ->patch("/tasks/{$this->task->id}/toggle")
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', [
            'id' => $this->task->id,
            'status' => 'pending',
        ]);
    }

    public function test_owner_can_still_access_own_task(): void
    {
        $this->actingAs($this->owner)
            ->get("/tasks/{$this->task->id}")
            ->assertOk();
    }
}
