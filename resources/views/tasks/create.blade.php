@extends('layouts.app')

@section('title', 'Tambah Tugas')

@section('content')
    <div class="mx-auto max-w-md rounded bg-white p-6 shadow">
        <h1 class="mb-4 text-xl font-semibold">Tambah Tugas</h1>

        <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
            @csrf
            @include('tasks._form')

            <div class="flex gap-3">
                <button type="submit" class="rounded bg-gray-900 px-4 py-2 text-white hover:bg-gray-700">
                    Simpan
                </button>
                <a href="{{ route('tasks.index') }}" class="px-4 py-2 text-gray-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
@endsection