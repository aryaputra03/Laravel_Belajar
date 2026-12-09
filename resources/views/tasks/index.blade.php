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

    <div class="space-y-3">
        @forelse ($tasks as $task)
            @include('tasks._row', ['task' => $task])
        @empty
            <p class="text-gray-500">Belum ada tugas.</p>
        @endforelse
    </div>
@endsection