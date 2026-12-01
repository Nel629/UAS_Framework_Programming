@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('heading', 'Tambah Kategori')

@section('content')
    <div class="max-w-xl rounded-2xl border border-line bg-surface p-6">
        @include('admin.categories._form', [
            'category' => $category,
            'action'   => route('admin.categories.store'),
            'method'   => 'POST',
        ])
    </div>
@endsection
