@extends('layouts.guest')
@section('title', 'Sign in')
@section('content')
    <h1 class="mb-6 font-display text-xl font-semibold">Welcome back</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-clay/30 bg-clay/10 px-3 py-2 text-sm text-clay">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="mb-1 block text-sm font-medium text-slate">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="input-field">
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium text-slate">Password</label>
            <input type="password" name="password" required class="input-field">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate">
            <input type="checkbox" name="remember" class="rounded border-mist text-moss focus:ring-moss">
            Remember me
        </label>
        <button type="submit" class="btn-primary w-full">Sign in</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate">
        New here? <a href="{{ route('register') }}" class="font-medium text-moss hover:underline">Create an account</a>
    </p>
@endsection
