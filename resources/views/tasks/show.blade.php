@extends('layouts.app')

@section('title', $task->title)

@section('content')
    <div class="rounded bg-white p-6 shadow">
        <h1 class="text-xl font-semibold">{{ $task->title }}</h1>

        <dl class="mt-4 space-y-2 text-sm">
            <div>
                <dt class="text-gray-500">Status</dt>
                <dd>{{ $task->status }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Tenggat</dt>
                <dd>{{ $task->due_date ? $task->due_date->format('d M Y') : '-' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Deskripsi</dt>
                <dd class="whitespace-pre-line">{{ $task->description ?: '-' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex gap-4 text-sm">
            @can('update', $task)
                <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:underline">Ubah</a>
            @endcan
            <a href="{{ route('tasks.index') }}" class="text-gray-600 hover:underline">Kembali</a>
        </div>
    </div>
@endsection