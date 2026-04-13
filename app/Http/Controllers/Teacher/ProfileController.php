<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $teacher = auth()->user()->teacher;
        return view('teacher.profile', compact('teacher'));
    }

    public function update(Request $request)
    {
        $user    = auth()->user();
        $teacher = $user->teacher;

        $data = $request->validate([
            'phone'           => 'nullable|string|max:20',
            'address'         => 'nullable|string',
            'qualification'   => 'nullable|string|max:200',
            'language'        => 'required|in:sw,en',
            'current_password'=> 'nullable|string',
            'new_password'    => 'nullable|string|min:8|confirmed',
            'profile_photo'   => 'nullable|image|max:2048',
        ]);

        // Update language
        $user->update(['phone' => $data['phone'], 'language' => $data['language']]);
        session(['locale' => $data['language']]);

        // Update teacher record
        $teacher?->update(['qualification' => $data['qualification'], 'address' => $data['address'] ?? null]);

        // Change password
        if (!empty($data['current_password']) && !empty($data['new_password'])) {
            if (!Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => app()->getLocale() === 'sw' ? 'Neno la siri la zamani si sahihi.' : 'Current password is incorrect.']);
            }
            $user->update(['password' => Hash::make($data['new_password'])]);
        }

        // Upload photo
        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) Storage::disk('public')->delete($user->profile_photo);
            $path = $request->file('profile_photo')->store('avatars', 'public');
            $user->update(['profile_photo' => $path]);
        }

        return back()->with('success', __('messages.updated_success'));
    }
}
