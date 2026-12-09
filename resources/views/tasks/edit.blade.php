@extends('layouts.app')

@section('title', 'Ubah Tugas')

@section('content')
    <div class="mx-auto max-w-md rounded bg-white p-6 shadow">
        <h1 class="mb-4 text-xl font-semibold">Ubah Tugas</h1>

        <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-4">
            @csrf
            @method('PUT')
            @include('tasks._form')

            <div class="flex gap-3">
                <button type="submit" class="rounded bg-gray-900 px-4 py-2 text-white hover:bg-gray-700">
                    Perbarui
                </button>
                <a href="{{ route('tasks.index') }}" class="px-4 py-2 text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
@endsection