@extends('layouts.auth')

@section('title', 'Sign In')

@section('header')
    Sign in to your account
@endsection

@section('content')
    @if(session('status'))
        <div class="mb-6 rounded-lg bg-green-50 p-4 border border-green-200">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">
                        {{ session('status') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <form class="space-y-6" action="{{ route('login') }}" method="POST">
        @csrf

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
                    autofocus
                    class="input-field @error('email') input-error @enderror"
                    placeholder="you@example.com"
                >
            </div>
            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="input-label">Password</label>
                <div class="text-sm">
                    <a href="{{ route('password.request') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">
                        Forgot password?
                    </a>
                </div>
            </div>
            <div class="mt-2">
                <input 
                    id="password" 
                    name="password" 
                    type="password" 
                    autocomplete="current-password" 
                    required
                    class="input-field @error('password') input-error @enderror"
                    placeholder="••••••••"
                >
            </div>
            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center">
            <input 
                id="remember" 
                name="remember" 
                type="checkbox" 
                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
            >
            <label for="remember" class="ml-3 block text-sm leading-6 text-gray-700">
                Remember me
            </label>
        </div>

        <div>
            <button type="submit" class="btn-primary">
                Sign in
            </button>
        </div>
    </form>
@endsection

@section('footer')
    <span class="text-gray-500">Don't have an account?</span>
    <a href="{{ route('register') }}" class="ml-1 font-semibold leading-6 text-indigo-600 hover:text-indigo-500">
        Create an account
    </a>
@endsection