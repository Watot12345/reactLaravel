@extends('layouts.app')

@section('title', 'Create User')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Create User</h1>
        <p class="mt-1 text-sm text-gray-500">Add a new user to the system.</p>
    </div>

    <div class="card max-w-2xl">
        <div class="card-body">
            <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="input-label">Full Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="input-field mt-2 @error('name') input-error @enderror" required>
                    @error('name') <p class="error-message">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="input-label">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="input-field mt-2 @error('email') input-error @enderror" required>
                    @error('email') <p class="error-message">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="input-label">Password</label>
                    <input type="password" name="password" id="password" class="input-field mt-2 @error('password') input-error @enderror" required>
                    @error('password') <p class="error-message">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="input-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="input-field mt-2" required>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="verified" id="verified" value="1" class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="verified" class="text-sm text-gray-700">Mark email as verified</label>
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                    <button type="submit" class="btn-primary">Create User</button>
                    <a href="{{ route('users.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection 
