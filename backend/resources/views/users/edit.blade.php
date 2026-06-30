@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
    <div class="mb-8">
        <div class="flex items-center gap-4">
            <a href="{{ route('users.index') }}" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Edit User</h1>
                <p class="mt-1 text-sm text-gray-500">Update user information for {{ $user->name }}</p>
            </div>
        </div>
    </div>

    <div class="max-w-2xl">
        <!-- User Info Card -->
        <div class="card mb-6">
            <div class="card-header">
                <h3 class="text-lg font-semibold text-gray-900">User Information</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Name -->
                    <div>
                        <label for="name" class="input-label">Full Name</label>
                        <div class="mt-2">
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $user->name) }}"
                                class="input-field @error('name') input-error @enderror"
                                required
                            >
                        </div>
                        @error('name')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="input-label">Email Address</label>
                        <div class="mt-2">
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $user->email) }}"
                                class="input-field @error('email') input-error @enderror"
                                required
                            >
                        </div>
                        @error('email')
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password (Optional) -->
                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="text-sm font-medium text-gray-900 mb-4">Change Password (leave blank to keep current)</h4>

                        <div class="space-y-4">
                            <div>
                                <label for="password" class="input-label">New Password</label>
                                <div class="mt-2">
                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="input-field @error('password') input-error @enderror"
                                        placeholder="Min. 8 characters"
                                    >
                                </div>
                                @error('password')
                                    <p class="error-message">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="input-label">Confirm New Password</label>
                                <div class="mt-2">
                                    <input
                                        type="password"
                                        name="password_confirmation"
                                        id="password_confirmation"
                                        class="input-field"
                                        placeholder="Confirm password"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Email Verification -->
                    <div class="border-t border-gray-200 pt-6">
                        <div class="flex items-center gap-3">
                            <input
                                type="checkbox"
                                name="verified"
                                id="verified"
                                value="1"
                                {{ $user->email_verified_at ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500"
                            >
                            <div>
                                <label for="verified" class="text-sm font-medium text-gray-900">Email Verified</label>
                                <p class="text-xs text-gray-500">
                                    @if($user->email_verified_at)
                                        Verified on {{ $user->email_verified_at->format('M d, Y h:i A') }}
                                    @else
                                        Not yet verified
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                        <button type="submit" class="btn-primary">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                            Save Changes
                        </button>
                        <a href="{{ route('users.index') }}" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Danger Zone -->
        @if(Auth::id() !== $user->id)
            <div class="card border border-red-200">
                <div class="card-header bg-red-50">
                    <h3 class="text-lg font-semibold text-red-800">Danger Zone</h3>
                </div>
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Delete this user</p>
                            <p class="text-xs text-gray-500">Once deleted, all data will be permanently removed.</p>
                        </div>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">
                                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                </svg>
                                Delete User
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
