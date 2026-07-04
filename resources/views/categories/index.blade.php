@extends('layouts.app')
@section('title', 'Categories')
@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-semibold text-ink">Categories</h1>
        <a href="{{ route('categories.create') }}" class="btn-primary">+ New category</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($categories as $category)
            <div class="card">
                <div class="mb-2 flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full" style="background-color: {{ $category->color }}"></span>
                    <p class="font-medium text-ink">{{ $category->name }}</p>
                </div>
                <p class="mb-4 text-sm text-slate">{{ $category->tasks_count }} task(s)</p>
                <div class="flex gap-3 text-sm">
                    <a href="{{ route('categories.edit', $category) }}" class="text-moss hover:underline">Edit</a>
                    <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-slate hover:text-clay">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate">No categories yet.</p>
        @endforelse
    </div>
@endsection
