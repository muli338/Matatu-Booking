@extends('layouts.admin')

@section('content')
<div class="container max-w-xl mx-auto py-8">
    <h2 class="text-2xl font-semibold mb-6">👤 Admin Profile</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    {{-- Profile Info --}}
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="bg-white p-6 rounded shadow mb-6">
        @csrf
        @method('PATCH')

        <div class="mb-4">
            <label class="block mb-1 font-medium">Name</label>
            <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Email</label>
            <input type="email" name="email" class="w-full border rounded p-2" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Profile Photo</label>
            <input type="file" name="profile_photo" class="w-full border rounded p-2">
            @if ($user->profile_photo_path)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile Photo" class="h-16 w-16 object-cover rounded-full border">
                </div>
            @endif
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Profile</button>
    </form>

    {{-- Change Password --}}
    <form method="POST" action="{{ route('admin.profile.password') }}" class="bg-white p-6 rounded shadow">
        @csrf
        @method('PATCH')
        <div class="mb-4">
            <label class="block mb-1 font-medium">Current Password</label>
            <input type="password" name="current_password" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">New Password</label>
            <input type="password" name="password" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="w-full border rounded p-2" required>
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Change Password</button>
    </form>
</div>
@endsection
