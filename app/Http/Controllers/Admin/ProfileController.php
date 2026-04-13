<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user       = auth()->user();
        $stats      = [
            'total_students' => \App\Models\Student::where('is_active', true)->count(),
            'total_teachers' => \App\Models\Teacher::where('is_active', true)->count(),
            'total_exams'    => \App\Models\Exam::count(),
        ];
        $recentLogs = array_slice(session('activity_log', []), 0, 5);

        return view('admin.profile', compact('user', 'stats', 'recentLogs'));
    }

    // ── Update profile info ───────────────────────────────────────────
    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'  => 'required|string|max:200',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($data);

        DashboardController::logActivity('profile_updated', 'Admin updated profile information');

        return back()->with('success', app()->getLocale() === 'sw'
            ? 'Wasifu umehifadhiwa!'
            : 'Profile updated successfully!');
    }

    // ── Upload / change profile photo ─────────────────────────────────
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'photo.image'    => app()->getLocale() === 'sw' ? 'Tuma picha tu (jpg, png, webp).' : 'File must be an image.',
            'photo.max'      => app()->getLocale() === 'sw' ? 'Picha isizidi 2MB.' : 'Image must not exceed 2MB.',
            'photo.mimes'    => 'Allowed formats: jpg, jpeg, png, webp.',
        ]);

        $user = auth()->user();

        // Delete old photo if exists
        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        // Store new photo
        $path = $request->file('photo')->store('profile-photos', 'public');
        $user->update(['profile_photo' => $path]);

        DashboardController::logActivity('photo_updated', 'Admin updated profile photo');

        return back()->with('success', app()->getLocale() === 'sw'
            ? 'Picha imebadilishwa!'
            : 'Profile photo updated!');
    }

    // ── Remove profile photo ──────────────────────────────────────────
    public function removePhoto()
    {
        $user = auth()->user();

        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $user->update(['profile_photo' => null]);

        DashboardController::logActivity('photo_removed', 'Admin removed profile photo');

        return back()->with('success', app()->getLocale() === 'sw'
            ? 'Picha imefutwa.'
            : 'Profile photo removed.');
    }

    // ── Change password ───────────────────────────────────────────────
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' =>
                app()->getLocale() === 'sw' ? 'Nywila ya sasa si sahihi.' : 'Current password is incorrect.'
            ]);
        }

        $user->update(['password' => Hash::make($request->password)]);

        DashboardController::logActivity('password_changed', 'Admin changed their password');

        return back()->with('success', app()->getLocale() === 'sw'
            ? 'Nywila imebadilishwa!'
            : 'Password changed successfully!');
    }
}