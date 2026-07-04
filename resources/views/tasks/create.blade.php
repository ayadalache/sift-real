@extends('layouts.app')
@section('title', 'New task')
@section('content')
    <h1 class="mb-6 font-display text-3xl font-semibold text-ink">New task</h1>

    <form method="POST" action="{{ route('tasks.store') }}" class="card max-w-xl space-y-4">
        @csrf
        @include('tasks._form')
        <button type="submit" class="btn-primary">Add task</button>
    </form>
@endsection
