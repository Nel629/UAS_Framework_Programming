@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="mx-auto max-w-md rounded-2xl border border-line bg-surface p-8 text-center">
        <p class="text-5xl font-extrabold text-primary">403</p>
        <h1 class="mt-3 text-xl font-bold">Akses ditolak</h1>
        <p class="mt-2 text-sm text-muted">Anda tidak memiliki izin untuk membuka halaman ini.</p>
        <a href="{{ route('dashboard') }}"
           class="mt-6 inline-block rounded-xl bg-linear-to-r from-primary to-secondary px-5 py-2.5 text-sm font-semibold">
            Kembali ke beranda
        </a>
    </div>
@endsection