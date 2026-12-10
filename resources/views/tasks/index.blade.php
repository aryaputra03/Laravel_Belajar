@extends('layouts.app')

@section('title', 'Tugas Saya')

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-xl font-semibold">Tugas Saya</h1>
        <a href="{{ route('tasks.create') }}"
           class="rounded bg-gray-900 px-4 py-2 text-sm text-white hover:bg-gray-700">
            Tambah Tugas
        </a>
    </div>

    <form method="GET" action="{{ route('tasks.index') }}" class="mb-4 flex items-center gap-2 text-sm">
        <label for="status">Filter:</label>
        <select id="status" name="status" onchange="this.form.submit()"
                class="rounded border px-2 py-1">
            <option value="">Semua status</option>
            <option value="pending" @selected($filter === 'pending')>Pending</option>
            <option value="in_progress" @selected($filter === 'in_progress')>Sedang dikerjakan</option>
            <option value="done" @selected($filter === 'done')>Selesai</option>
        </select>
        <noscript><button type="submit" class="rounded border px-2 py-1">Terapkan</button></noscript>
    </form>

    <div class="space-y-3">
        @forelse ($tasks as $task)
            @include('tasks._row', ['task' => $task])
        @empty
            <p class="text-gray-500">Belum ada tugas.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $tasks->links() }}
    </div>
@endsection