@extends('layouts.app')
@section('title', 'New category')
@section('content')
    <h1 class="mb-6 font-display text-3xl font-semibold text-ink">New category</h1>
    <form method="POST" action="{{ route('categories.store') }}" class="card max-w-md space-y-4">
        @csrf
        @include('categories._form')
        <button type="submit" class="btn-primary">Create category</button>
    </form>
@endsection
