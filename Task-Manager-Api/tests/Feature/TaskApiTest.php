<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    private function createTask(array $attributes = []): Task
    {
        return Task::create(array_merge([
            'title' => 'Study Laravel',
            'priority' => 'high',
        ], $attributes));
    }

    public function test_it_creates_a_pending_task_by_default(): void
    {
        $this->postJson('/tasks', ['title' => 'Study', 'priority' => 'low'])
            ->assertCreated()
            ->assertJsonPath('status', 'pending');

        $this->assertDatabaseHas('tasks', ['title' => 'Study']);
    }

    public function test_it_rejects_invalid_input(): void
    {
        $this->postJson('/tasks', ['priority' => 'urgent'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'priority']);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_it_rejects_a_past_due_date(): void
    {
        $this->postJson('/tasks', [
            'title' => 'Old',
            'priority' => 'low',
            'due_date' => now()->subDay()->format('Y-m-d'),
        ])->assertJsonValidationErrors('due_date');
    }

    public function test_it_filters_tasks_by_status(): void
    {
        $this->createTask();
        $completed = $this->createTask(['status' => 'completed']);

        $this->getJson('/tasks')->assertOk()->assertJsonCount(2);

        $this->getJson('/tasks?status=completed')
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $completed->id);
    }

    public function test_it_rejects_an_unknown_status_filter(): void
    {
        $this->getJson('/tasks?status=abc')->assertJsonValidationErrors('status');
    }

    public function test_it_updates_the_status(): void
    {
        $task = $this->createTask();

        $this->patchJson("/tasks/{$task->id}", ['status' => 'completed'])
            ->assertOk()
            ->assertJsonPath('status', 'completed');
    }

    public function test_it_deletes_a_task(): void
    {
        $task = $this->createTask();

        $this->deleteJson("/tasks/{$task->id}")->assertNoContent();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_it_returns_404_for_a_missing_task(): void
    {
        $this->deleteJson('/tasks/999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Task not found.');
    }
}
