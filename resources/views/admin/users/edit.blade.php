@extends('layouts.app')

@section('title', 'Edit User - Admin')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="ef-legacy-card overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="mb-6 text-2xl font-semibold text-white">Edit User: {{ $user->name }}</h2>
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-300">Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                class="ef-input-dark mt-1 block">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-300">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                class="ef-input-dark mt-1 block">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-300">Password (leave blank to keep current)</label>
                            <input type="password" name="password" id="password"
                                class="ef-input-dark mt-1 block">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-300">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="ef-input-dark mt-1 block">
                        </div>
                        <div>
                            <label for="role" class="block text-sm font-medium text-slate-300">Role</label>
                            <select name="role" id="role" required
                                class="ef-input-dark mt-1 block">
                                @foreach($roles as $role)
                                    <option value="{{ $role->value }}" {{ $user->hasRole($role->value) ? 'selected' : '' }}>
                                        {{ ucfirst($role->value) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded">
                            Update User
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="ml-4 text-slate-300 hover:text-white">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
