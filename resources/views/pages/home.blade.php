@extends('layouts.app')
@section('content')
    <div class="text-center">
        <h2 class="text-3xl font-bold mb-4">Welcome to Gastro Plus</h2>
        <p class="text-lg text-gray-700">Your trusted partner in gastronomy management.</p>
    </div>

    @guest
        <div class="mt-8 text-center">
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Zum Login</a>
        </div>
    @endguest
@endsection