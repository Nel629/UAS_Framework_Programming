@extends('layouts.guest')

@section('title', 'Login Admin')

@section('content')
    <div class="w-full max-w-md rounded-2xl border border-line bg-surface p-6 sm:p-8">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-linear-to-br from-primary to-secondary text-lg font-extrabold">A</span>
            <div>
                <h1 class="text-xl font-bold leading-tight">Login Admin</h1>
                <p class="text-xs text-muted">AniWorld Dashboard</p>
            </div>
        </div>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4" x-data="{ show: false }">
            @csrf
            <input type="hidden" name="admin_login" value="1">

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
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-linear-to-r from-primary to-secondary py-2.5 text-sm font-semibold transition hover:brightness-110">
                Masuk sebagai Admin
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-muted">
            <a href="{{ route('dashboard') }}" class="text-accent hover:underline">← Kembali ke beranda</a>
        </p>
    </div>
@endsection