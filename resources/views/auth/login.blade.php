@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto max-w-md rounded-2xl border border-line bg-surface p-6 sm:p-8">
        <h1 class="text-2xl font-bold">Masuk</h1>
        <p class="mt-1 text-sm text-muted">Masuk untuk menyimpan anime favorit Anda.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4" x-data="{ show: false }">
            @csrf

            <div>
                <label for="email" class="mb-1 block text-sm text-muted">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-line bg-card px-4 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
                @error('email') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm text-muted">Password</label>
                <div class="relative">
                    <input id="password" :type="show ? 'text' : 'password'" name="password" required
                           class="w-full rounded-xl border border-line bg-card py-2.5 pl-4 pr-11 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
                    <button type="button" @click="show = !show" aria-label="Lihat atau sembunyikan password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-muted hover:text-ink">
                        <x-heroicon-o-eye x-show="!show" class="h-5 w-5" />
                        <x-heroicon-o-eye-slash x-show="show" x-cloak class="h-5 w-5" />
                    </button>
                </div>
                @error('password') <p class="mt-1 text-xs text-red-400">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-muted">
                <input type="checkbox" name="remember" class="rounded border-line bg-card"> Ingat saya
            </label>

            <button type="submit"
                    class="w-full rounded-xl bg-linear-to-r from-primary to-secondary py-2.5 text-sm font-semibold transition hover:brightness-110">
                Masuk
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-muted">
            Belum punya akun? <a href="{{ route('register') }}" class="text-accent hover:underline">Daftar</a>
        </p>
    </div>
@endsection