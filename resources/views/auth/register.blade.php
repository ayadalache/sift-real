@extends('layouts.guest')
@section('title', 'Create account')
@section('content')
    <h1 class="mb-6 font-display text-xl font-semibold">Create your account</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-clay/30 bg-clay/10 px-3 py-2 text-sm text-clay">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="mb-1 block text-sm font-medium text-slate">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus class="input-field">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="input-field">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate">Password</label>
            <input type="password" name="password" required class="input-field">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate">Confirm password</label>
            <input type="password" name="password_confirmation" required class="input-field">
        </div>
        <button type="submit" class="btn-primary w-full">Create account</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate">
        Already have an account? <a href="{{ route('login') }}" class="font-medium text-moss hover:underline">Sign in</a>
    </p>
@endsection
