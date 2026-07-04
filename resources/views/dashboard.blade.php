@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="mb-8">
        <h1 class="font-display text-3xl font-semibold text-ink">Good to see you, {{ auth()->user()->name }}.</h1>
        <p class="mt-1 text-slate">Here's where things stand today.</p>
    </div>

    <div class="mb-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="card">
            <p class="font-mono text-2xl font-medium text-ink">{{ $stats['pending'] }}</p>
            <p class="text-sm text-slate">Pending</p>
        </div>
        <div class="card">
            <p class="font-mono text-2xl font-medium text-moss-dark">{{ $stats['completed'] }}</p>
            <p class="text-sm text-slate">Completed</p>
        </div>
        <div class="card">
            <p class="font-mono text-2xl font-medium text-clay">{{ $stats['overdue'] }}</p>
            <p class="text-sm text-slate">Overdue</p>
        </div>
        <div class="card">
            <p class="font-mono text-2xl font-medium text-ink">{{ $stats['total'] }}</p>
            <p class="text-sm text-slate">Total tasks</p>
        </div>
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
        <section>
            <h2 class="mb-3 font-display text-lg font-semibold">Due today</h2>
            @forelse ($today as $task)
                <div class="card mb-3 flex items-center justify-between">
                    <div>
                        <p class="font-medium text-ink">{{ $task->title }}</p>
                        @if ($task->category)
                            <span class="mt-1 inline-flex items-center gap-1 text-xs text-slate">
                                <span class="h-2 w-2 rounded-full" style="background-color: {{ $task->category->color }}"></span>
                                {{ $task->category->name }}
                            </span>
                        @endif
                    </div>
                    <span class="rounded-full px-2 py-1 text-xs font-medium {{ $task->priority === 'high' ? 'bg-clay/10 text-clay' : 'bg-mist text-slate' }}">{{ ucfirst($task->priority) }}</span>
                </div>
            @empty
                <p class="text-sm text-slate">Nothing due today. Good pace.</p>
            @endforelse
        </section>

        <section>
            <h2 class="mb-3 font-display text-lg font-semibold">Overdue</h2>
            @forelse ($overdue as $task)
                <div class="card mb-3 flex items-center justify-between border-clay/30">
                    <div>
                        <p class="font-medium text-ink">{{ $task->title }}</p>
                        <p class="mt-1 font-mono text-xs text-clay">{{ $task->due_date->format('M j') }}</p>
                    </div>
                    <a href="{{ route('tasks.edit', $task) }}" class="text-sm text-moss hover:underline">Review</a>
                </div>
            @empty
                <p class="text-sm text-slate">Nothing overdue. Clean slate.</p>
            @endforelse
        </section>
    </div>

    <section class="mt-10">
        <h2 class="mb-3 font-display text-lg font-semibold">Coming up</h2>
        <div class="card divide-y divide-mist">
            @forelse ($upcoming as $task)
                <div class="flex items-center justify-between py-3 first:pt-0 last:pb-0">
                    <p class="font-medium text-ink">{{ $task->title }}</p>
                    <p class="font-mono text-xs text-slate">{{ $task->due_date->format('M j') }}</p>
                </div>
            @empty
                <p class="text-sm text-slate">No upcoming tasks scheduled.</p>
            @endforelse
        </div>
    </section>
@endsection
