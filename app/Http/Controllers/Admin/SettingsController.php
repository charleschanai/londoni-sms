<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = $this->getSettings();
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'school_name'    => 'required|string|max:200',
            'school_address' => 'nullable|string|max:300',
            'school_phone'   => 'nullable|string|max:30',
            'school_email'   => 'nullable|email|max:100',
            'school_motto'   => 'nullable|string|max:200',
            'default_lang'   => 'required|in:sw,en',
            'timezone'       => 'required|string',
        ]);

        foreach ($data as $key => $value) {
            session(['school_setting_' . $key => $value]);
        }

        // Log activity
        $this->logActivity('settings_updated', 'System settings updated');

        return back()->with('success', app()->getLocale() === 'sw'
            ? 'Mipangilio imehifadhiwa!'
            : 'Settings saved successfully!');
    }

    public static function getSettings(): array
    {
        return [
            'school_name'    => session('school_setting_school_name',    'Londoni Secondary School'),
            'school_address' => session('school_setting_school_address', 'Dar es Salaam, Tanzania'),
            'school_phone'   => session('school_setting_school_phone',   '+255 22 000 0000'),
            'school_email'   => session('school_setting_school_email',   'info@londoni.ac.tz'),
            'school_motto'   => session('school_setting_school_motto',   'Elimu Bora kwa Mustakabali Mkubwa'),
            'default_lang'   => session('school_setting_default_lang',   'sw'),
            'timezone'       => session('school_setting_timezone',       'Africa/Dar_es_Salaam'),
        ];
    }

    private function logActivity(string $action, string $description): void
    {
        $logs = session('activity_log', []);
        array_unshift($logs, [
            'user'        => auth()->user()->name,
            'role'        => auth()->user()->role,
            'action'      => $action,
            'description' => $description,
            'ip'          => request()->ip(),
            'time'        => now()->toDateTimeString(),
        ]);
        session(['activity_log' => array_slice($logs, 0, 100)]);
    }
}