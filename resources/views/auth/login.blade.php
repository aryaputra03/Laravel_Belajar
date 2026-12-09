@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="mx-auto max-w-md rounded bg-white p-6 shadow">
        <h1 class="mb-4 text-xl font-semibold">Login</h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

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

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>

            <button type="submit" class="w-full rounded bg-gray-900 py-2 text-white hover:bg-gray-700">
                Masuk
            </button>
        </form>
    </div>
@endsection