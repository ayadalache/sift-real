@extends('layouts.app')
@section('title', 'Edit task')
@section('content')
    <h1 class="mb-6 font-display text-3xl font-semibold text-ink">Edit task</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}" class="card max-w-xl space-y-4">
        @csrf
        @method('PUT')
        @include('tasks._form')
        <button type="submit" class="btn-primary">Save changes</button>
    </form>
@endsection
