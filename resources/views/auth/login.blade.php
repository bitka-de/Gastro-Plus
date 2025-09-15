@extends('layouts.admin')

@section('title', 'Login')

@section('content')

    <div class="absolute inset-0 z-0"
        style="background-image: url('{{ asset('images/login_bg.jpg') }}'); background-size: 20vw; background-repeat: repeat; opacity: 0.1;">
    </div>

    <section class="min-h-screen flex items-center justify-center relative overflow-hidden">

        <div class="relative z-10 w-full flex items-center justify-center">

            <div class="gp-form">
                <div class="flex flex-col items-center">
                    <h2 class="text-3xl font-extrabold text-gray-800 text-center">{{ config('app.name') }}</h2>
                    <p class="text-gray-500 text-sm mt-1 text-center">Melde dich an, um fortzufahren</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div>
                        <label for="email">E-Mail</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="password">Passwort</label>
                        <input id="password" type="password" name="password" required>
                        @error('password')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-4 flex items-center">
                        <input type="checkbox" name="remember" id="remember"
                            class="mr-2 accent-gray-600 text-gray-600 focus:ring-gray-400"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember" class="text-gray-700">Angemeldet bleiben</label>
                    </div>
                    <button type="submit" class="relative">
                        <span>Login</span>

                        <svg viewBox="0 0 256 256"
                            class="size-5 fill-current absolute right-4 top-1/2 transform -translate-y-1/2">
                            <path
                                d="m221.66 133.66-72 72a8 8 0 0 1-11.32-11.32L196.69 136H40a8 8 0 0 1 0-16h156.69l-58.35-58.34a8 8 0 0 1 11.32-11.32l72 72a8 8 0 0 1 0 11.32Z" />
                        </svg>
                    </button>
                </form>
            </div>
    </section>
@endsection
