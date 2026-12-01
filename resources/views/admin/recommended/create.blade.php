@extends('layouts.admin')

@section('title', 'Tambah Anime Rekomendasi')
@section('heading', 'Tambah Anime Rekomendasi')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-line bg-surface p-6">
        @include('admin.recommended._form', [
            'item'       => $item,
            'categories' => $categories,
            'action'     => route('admin.recommended.store'),
            'method'     => 'POST',
        ])
    </div>
@endsection
