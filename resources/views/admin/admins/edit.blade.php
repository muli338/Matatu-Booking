{{-- resources/views/admin/admins/edit.blade.php --}}
@extends('layouts.admin')

@section('content')
<div class="container max-w-2xl mx-auto py-6">
    <h2 class="text-2xl font-semibold mb-4">✏️ Edit Admin</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.admins.update', $admin->id) }}" enctype="multipart/form-data" class="bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label>Name</label>
            <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $admin->name) }}" required>
        </div>

        <div class="mb-4">
            <label>Email</label>
            <input type="email" name="email" class="w-full border rounded p-2" value="{{ old('email', $admin->email) }}" required>
        </div>

        <div class="mb-4">
            <label>Phone Number</label>
            <input type="text" name="phone" class="w-full border rounded p-2" value="{{ old('phone', $admin->phone) }}">
        </div>

        <div class="mb-4">
            <label>Title</label>
            <input type="text" name="title" class="w-full border rounded p-2" value="{{ old('title', $admin->title) }}">
        </div>

        <div class="mb-4">
            <label>Place of Work</label>
            <input type="text" name="place_of_work" class="w-full border rounded p-2" value="{{ old('place_of_work', $admin->place_of_work) }}">
        </div>

        <div class="mb-4">
            <label>New Password <small class="text-muted">(Leave blank to keep current)</small></label>
            <input type="password" name="password" class="w-full border rounded p-2">
        </div>

        <div class="mb-4">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="w-full border rounded p-2">
        </div>

        <div class="mb-4">
            <label>Profile Photo</label>
            <input type="file" name="profile_photo" class="w-full border rounded p-2">
            @if ($admin->profile_photo_path)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $admin->profile_photo_path) }}" alt="Profile Photo" class="h-16 rounded">
                </div>
            @endif
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update Admin</button>
    </form>
</div>
@endsection
