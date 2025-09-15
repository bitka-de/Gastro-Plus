@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded shadow mt-8">
    <h2 class="text-3xl font-bold mb-4">Hallo {{ Auth::user()->name }}</h2>
    <p class="text-gray-700">Du bist erfolgreich eingeloggt.</p>
    <div class="mt-6">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-600 hover:underline bg-transparent border-none p-0 cursor-pointer">Logout</button>
        </form>
    </div>
</div>
@endsection
