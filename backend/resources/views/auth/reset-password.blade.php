@extends('layouts.auth')

@section('title', 'Reset Password')

@section('header')
    Set new password
@endsection

@section('content')
    <form class="space-y-6" action="{{ route('password.store') }}" method="POST">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="input-label">Email address</label>
            <div class="mt-2">
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    autocomplete="email" 
                    value="{{ old('email', $request->email) }}"
                    required
                    readonly
                    class="input-field bg-gray-50 @error('email') input-error @enderror"
                >
            </div>
            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="input-label">New password</label>
            <div class="mt-2">
                <input 
                    id="password" 
                    name="password" 
                    type="password" 
                    autocomplete="new-password" 
                    required
                    autofocus
                    class="input-field @error('password') input-error @enderror"
                    placeholder="••••••••"
                >
            </div>
            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="input-label">Confirm new password</label>
            <div class="mt-2">
                <input 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    type="password" 
                    autocomplete="new-password" 
                    required
                    class="input-field"
                    placeholder="••••••••"
                >
            </div>
        </div>

        <div>
            <button type="submit" class="btn-primary">
                Reset password
            </button>
        </div>
    </form>
@endsection

@section('footer')
    <a href="{{ route('login') }}" class="font-semibold leading-6 text-indigo-600 hover:text-indigo-500 transition-colors">
        ← Back to login
    </a>
@endsection