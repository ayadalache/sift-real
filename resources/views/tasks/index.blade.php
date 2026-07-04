@extends('layouts.app')
@section('title', 'Tasks')
@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-display text-3xl font-semibold text-ink">Tasks</h1>
        <a href="{{ route('tasks.create') }}" class="btn-primary">+ New task</a>
    </div>

    <form method="GET" class="mb-6 flex flex-wrap gap-3">
        <select name="category" onchange="this.form.submit()" class="input-field w-auto">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" class="input-field w-auto">
            <option value="">All statuses</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
    </form>

    <div class="space-y-3">
        @forelse ($tasks as $task)
            <div class="card flex items-center gap-4 {{ $task->is_completed ? 'opacity-60' : '' }}">
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="sift-check {{ $task->is_completed ? 'is-checked' : '' }}" aria-label="Toggle complete">
                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="1" y="1" width="22" height="22" rx="6" stroke="currentColor" stroke-width="2"/>
                            <path d="M6 12.5L10 16.5L18 8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="sift-check-mark"/>
                        </svg>
                    </button>
                </form>

                <div class="flex-1">
                    <p class="font-medium text-ink {{ $task->is_completed ? 'line-through' : '' }}">{{ $task->title }}</p>
                    <div class="mt-1 flex items-center gap-3 text-xs text-slate">
                        @if ($task->category)
                            <span class="inline-flex items-center gap-1">
                                <span class="h-2 w-2 rounded-full" style="background-color: {{ $task->category->color }}"></span>
                                {{ $task->category->name }}
                            </span>
                        @endif
                        @if ($task->due_date)
                            <span class="font-mono {{ $task->isOverdue() ? 'text-clay' : '' }}">{{ $task->due_date->format('M j') }}</span>
                        @endif
                        <span class="rounded-full px-2 py-0.5 font-medium {{ $task->priority === 'high' ? 'bg-clay/10 text-clay' : 'bg-mist text-slate' }}">{{ ucfirst($task->priority) }}</span>
                    </div>
                </div>

                <a href="{{ route('tasks.edit', $task) }}" class="text-sm text-moss hover:underline">Edit</a>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-slate hover:text-clay">Delete</button>
                </form>
            </div>
        @empty
            <div class="card text-center text-slate">
                No tasks yet. <a href="{{ route('tasks.create') }}" class="text-moss hover:underline">Add your first one</a>.
            </div>
        @endforelse
    </div>
@endsection
