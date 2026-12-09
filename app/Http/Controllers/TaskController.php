<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = $request->user()->tasks()->latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $request->user()->tasks()->create($request->validated());

        return redirect()->route('tasks.index')->with('status', 'Tugas dibuat.');
    }

    public function show(Request $request, Task $task): View
    {
        $this->ensureOwner($request, $task);

        return view('tasks.show', compact('task'));
    }

    public function edit(Request $request, Task $task): View
    {
        $this->ensureOwner($request, $task);

        return view('tasks.edit', compact('task'));
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->ensureOwner($request, $task);

        $task->update($request->validated());

        return redirect()->route('tasks.index')->with('status', 'Tugas diperbarui.');
    }
    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $this->ensureOwner($request, $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Tugas dihapus.');
    }

    // Sementara: diganti Policy di Fase 5
    private function ensureOwner(Request $request, Task $task): void
    {
        abort_unless($task->user_id === $request->user()->id, 403);
    }
}