<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Auto-create settings if not existing
        if (!$user->settings) {
            $user->settings()->create([
                'notif_email' => true,
                'notif_sms' => false,
                'notif_status_updates' => true,
                'theme' => 'light',
                'allow_location' => true,
                'allow_analytics' => false,
            ]);
        }

        return view('settings', ['settings' => $user->settings]);
    }

    public function update(Request $request)
    {
        $settings = Auth::user()->settings;

        $settings->update([
            'notif_email'          => $request->has('notif_email'),
            'notif_sms'            => $request->has('notif_sms'),
            'notif_status_updates' => $request->has('notif_status_updates'),
            'theme'                => $request->theme,
            'allow_location'       => $request->has('allow_location'),
            'allow_analytics'      => $request->has('allow_analytics'),
        ]);

        return back()->with('success', 'Settings updated successfully!');
    }
}
