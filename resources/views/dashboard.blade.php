@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-xl font-semibold">Halo, {{ auth()->user()->name }}</h1>
    <p class="mt-2 text-gray-600">Kamu sudah login. Halaman tugas menyusul di Fase 3.</p>
@endsection