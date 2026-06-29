@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('header')
    Reset your password
@endsection

@section('content')
    <p class="text-sm text-gray-600 mb-6">
        Enter your email address and we'll send you a link to reset your password.
    </p>

    @if(session('status'))
        <div class="mb-6 rounded-lg bg-green-50 p-4">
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

    <form class="space-y-6" action="{{ route('password.email') }}" method="POST">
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
            <button type="submit" class="btn-primary">
                Send reset link
            </button>
        </div>
    </form>
@endsection

@section('footer')
    <a href="{{ route('login') }}" class="font-semibold leading-6 text-indigo-600 hover:text-indigo-500 transition-colors">
        ← Back to login
    </a>
@endsection