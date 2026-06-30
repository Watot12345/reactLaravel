@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
        <p class="mt-1 text-sm text-gray-500">Manage your account information and password.</p>
    </div>

    <div class="max-w-2xl space-y-6">
        <!-- Success Message -->
        @if(session('success'))
            <div id="alert-success" class="alert alert-success flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-primary-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
                <button onclick="dismissAlert('alert-success')" class="text-primary-400 hover:text-primary-600">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        @endif

        <!-- Profile Form -->
        <div class="card">
            <div class="card-header">
                <h3 class="text-lg font-semibold text-gray-900">Profile Information</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="input-label">Full Name</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="input-field @error('name') input-error @enderror" required>
                        </div>
                        @error('name') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="input-label">Email Address</label>
                        <div class="mt-2">
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="input-field @error('email') input-error @enderror" required>
                        </div>
                        @error('email') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-4 border-t border-gray-200">
                        <button type="submit" class="btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Password Form -->
        <div class="card">
            <div class="card-header">
                <h3 class="text-lg font-semibold text-gray-900">Update Password</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="input-label">Current Password</label>
                        <div class="mt-2">
                            <input type="password" name="current_password" id="current_password" class="input-field @error('current_password') input-error @enderror" required>
                        </div>
                        @error('current_password') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="input-label">New Password</label>
                        <div class="mt-2">
                            <input type="password" name="password" id="password" class="input-field @error('password') input-error @enderror" required>
                        </div>
                        @error('password') <p class="error-message">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="input-label">Confirm New Password</label>
                        <div class="mt-2">
                            <input type="password" name="password_confirmation" id="password_confirmation" class="input-field" required>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-200">
                        <button type="submit" class="btn-accent">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
