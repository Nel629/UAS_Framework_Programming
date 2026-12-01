@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('heading', 'Edit Kategori')

@section('content')
    <div class="max-w-xl rounded-2xl border border-line bg-surface p-6">
        @include('admin.categories._form', [
            'category' => $category,
            'action'   => route('admin.categories.update', $category),
            'method'   => 'PUT',
        ])
    </div>
@endsection
