<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $student = auth()->user()->student;
        return view('student.profile', compact('student'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'language'        => 'required|in:sw,en',
            'current_password'=> 'nullable|string',
            'new_password'    => 'nullable|string|min:8|confirmed',
            'profile_photo'   => 'nullable|image|max:2048',
        ]);

        $user->update(['language' => $data['language']]);
        session(['locale' => $data['language']]);

        if (!empty($data['current_password']) && !empty($data['new_password'])) {
            if (!Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => app()->getLocale() === 'sw' ? 'Neno la siri la zamani si sahihi.' : 'Current password is incorrect.']);
            }
            $user->update(['password' => Hash::make($data['new_password'])]);
        }

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) Storage::disk('public')->delete($user->profile_photo);
            $path = $request->file('profile_photo')->store('avatars', 'public');
            $user->update(['profile_photo' => $path]);
        }

        return back()->with('success', __('messages.updated_success'));
    }
}
