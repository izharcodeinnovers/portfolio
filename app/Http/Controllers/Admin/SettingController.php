<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        // Get first settings row or empty model
        $setting = Setting::first() ?? new Setting();

        return view('admin.settings.form', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string',
            'email' => 'nullable|email',
            'linkedin' => 'nullable|url',
            'github' => 'nullable|url',
            'resume_url' => 'nullable|url',
            'years_experience' => 'nullable|integer|min:0',
        ]);

        $setting = Setting::first();

        if ($setting) {
            // UPDATE
            $setting->update($data);
        } else {
            // INSERT
            Setting::create($data);
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Settings saved successfully');
    }
}
