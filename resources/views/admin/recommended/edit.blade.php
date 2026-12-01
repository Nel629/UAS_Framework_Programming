@extends('layouts.admin')

@section('title', 'Edit Anime Rekomendasi')
@section('heading', 'Edit Anime Rekomendasi')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-line bg-surface p-6">
        @include('admin.recommended._form', [
            'item'       => $item,
            'categories' => $categories,
            'action'     => route('admin.recommended.update', $item),
            'method'     => 'PUT',
        ])
    </div>
@endsection
