@extends('layouts.auth')

@section('title', 'Create Account')

@section('header')
    Create your account
@endsection

@section('content')
    <form class="space-y-6" action="{{ route('register') }}" method="POST">
        @csrf

        <!-- Name Field -->
        <div>
            <label for="name" class="input-label">Full name</label>
            <div class="mt-2">
                <input 
                    id="name" 
                    name="name" 
                    type="text" 
                    autocomplete="name" 
                    value="{{ old('name') }}"
                    required 
                    autofocus
                    class="input-field @error('name') input-error @enderror"
                    placeholder="John Doe"
                >
            </div>
            @error('name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Field -->
        <div>
            <label for="email" class="input-label">Email address</label>
            <div class="mt-2">
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    autocomplete="email" 
                    value="{{ old('email') }}"
                    required
                    class="input-field @error('email') input-error @enderror"
                    placeholder="you@example.com"
                >
            </div>
            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Field -->
        <div>
            <label for="password" class="input-label">Password</label>
            <div class="mt-2">
                <input 
                    id="password" 
                    name="password" 
                    type="password" 
                    autocomplete="new-password" 
                    required
                    class="input-field @error('password') input-error @enderror"
                    placeholder="••••••••"
                >
            </div>
            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password Field -->
        <div>
            <label for="password_confirmation" class="input-label">Confirm password</label>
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

        <!-- Terms and Conditions -->
        <div class="flex items-start">
            <div class="flex h-5 items-center">
                <input 
                    id="terms" 
                    name="terms" 
                    type="checkbox" 
                    required
                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600 cursor-pointer"
                >
            </div>
            <div class="ml-3">
                <label for="terms" class="text-sm leading-6 text-gray-600 cursor-pointer">
                    I agree to the 
                    <a href="#" class="font-semibold text-indigo-600 hover:text-indigo-500">Terms of Service</a> 
                    and 
                    <a href="#" class="font-semibold text-indigo-600 hover:text-indigo-500">Privacy Policy</a>
                </label>
            </div>
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit" class="btn-primary">
                Create account
            </button>
        </div>
    </form>
@endsection

@section('footer')
    <span class="text-gray-500">Already have an account?</span>
    <a href="{{ route('login') }}" class="ml-1 font-semibold leading-6 text-indigo-600 hover:text-indigo-500 transition-colors">
        Sign in
    </a>
@endsection