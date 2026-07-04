@extends('layouts.app')
@section('title', 'Edit category')
@section('content')
    <h1 class="mb-6 font-display text-3xl font-semibold text-ink">Edit category</h1>
    <form method="POST" action="{{ route('categories.update', $category) }}" class="card max-w-md space-y-4">
        @csrf
        @method('PUT')
        @include('categories._form')
        <button type="submit" class="btn-primary">Save changes</button>
    </form>
@endsection
