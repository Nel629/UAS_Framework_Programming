@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="mx-auto max-w-md rounded-2xl border border-line bg-surface p-6 sm:p-8">
        <h1 class="text-2xl font-bold">Buat Akun</h1>
        <p class="mt-1 text-sm text-muted">Gratis, hanya untuk menyimpan favorit Anda.</p>

        @php
            $input = 'w-full rounded-xl border border-line bg-card px-4 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30';
        @endphp

        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="mb-1 block text-sm text-muted">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="{{ $input }}">
                @error('name') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm text-muted">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="{{ $input }}">
                @error('email') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm text-muted">Password (min. 8 karakter)</label>
                <input id="password" type="password" name="password" required class="{{ $input }}">
                @error('password') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm text-muted">Ulangi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="{{ $input }}">
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-linear-to-r from-primary to-secondary py-2.5 text-sm font-semibold transition hover:brightness-110">
                Daftar
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-muted">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-accent hover:underline">Masuk</a>
        </p>
    </div>
@endsection