@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="mx-auto max-w-md rounded bg-white p-6 shadow">
        <h1 class="mb-4 text-xl font-semibold">Register</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}"
                       class="w-full rounded border px-3 py-2">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       class="w-full rounded border px-3 py-2">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm">Password</label>
                <input id="password" name="password" type="password"
                       class="w-full rounded border px-3 py-2">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       class="w-full rounded border px-3 py-2">
            </div>

            <button type="submit" class="w-full rounded bg-gray-900 py-2 text-white hover:bg-gray-700">
                Daftar
            </button>
        </form>
    </div>
@endsection