<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationSettingController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        return view('settings.notifications', compact('user'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'email_notifications_enabled' => 'nullable|boolean',
            'default_reminder_type'       => 'nullable|in:1_hour_before,3_hours_before,1_day_before',
        ]);

        $user = Auth::user();
        $user->update([
            'email_notifications_enabled' => $request->boolean('email_notifications_enabled'),
            'default_reminder_type'       => $validated['default_reminder_type'] ?? null,
        ]);

        return back()->with('success', 'Preferensi notifikasi berhasil diperbarui!');
    }

    
}
