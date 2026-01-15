<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Trip;
use App\Models\Matatu;
use App\Models\Booking;

class AdminUserController extends Controller
{
    // Passenger views

    public function dashboard()
{
    return view('passenger.dashboard');
}

public function bookings()
{
    return view('passenger.bookings');
}

public function tripSearch()
{
    return view('passenger.trip-search');
}

public function profile()
{
    return view('passenger.profile');
}

public function notifications()
{
    return view('passenger.notifications');
}


    // Admin management views (blade views)

    public function index()
    {
        $admins = User::where('is_admin', true)->get();
        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.admins.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email',
            'phone'           => 'nullable|string|max:20',
            'title'           => 'nullable|string|max:100',
            'place_of_work'   => 'nullable|string|max:100',
            'password'        => 'required|string|min:6|confirmed',
            'profile_photo'   => 'nullable|image|max:10000',
        ]);

        $data['is_admin'] = true;
        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        User::create($data);

        return redirect()->route('admin.admins.index')->with('success', 'Admin created successfully');
    }

    public function edit(User $admin)
    {
        return view('admin.admins.edit', compact('admin'));
    }

    public function update(Request $request, User $admin)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email,' . $admin->id,
            'phone'           => 'nullable|string|max:20',
            'title'           => 'nullable|string|max:100',
            'place_of_work'   => 'nullable|string|max:100',
            'password'        => 'nullable|string|min:6|confirmed',
            'profile_photo'   => 'nullable|image|max:10000',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('profile_photo')) {
            if ($admin->profile_photo) {
                Storage::disk('public')->delete($admin->profile_photo);
            }
            $data['profile_photo'] = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        $admin->update($data);

        return redirect()->route('admin.admins.index')->with('success', 'Admin updated successfully');
    }

    public function destroy(User $admin)
    {
        if ($admin->profile_photo_path) {
            Storage::disk('public')->delete($admin->profile_photo_path);
        }
        $admin->delete();

        return redirect()->route('admin.admins.index')->with('success', 'Admin deleted successfully');
    }
}
