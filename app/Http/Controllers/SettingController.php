<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        // Assuming you only have one settings row
        $setting = Setting::first();
        return view('backend.content.basicinfo.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'welcome_text' => 'required|string',
            'about_us' => 'required|string',
            'bkash' => 'nullable|string|max:20',
            'nagad' => 'nullable|string|max:20',
            'rocket' => 'nullable|string|max:20',
            'bank_account' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $setting = Setting::firstOrCreate(['id' => 1]);

        $setting->welcome_text = $request->welcome_text;
        $setting->about_us = $request->about_us;
        $setting->maintain_mode = $request->has('maintain_mode') ? 1 : 0;

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'setting_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);

            // delete old image if exists
            if (!empty($setting->image) && file_exists(public_path('uploads/settings/' . $setting->image))) {
                unlink(public_path('uploads/settings/' . $setting->image));
            }

            $setting->image = $filename;
        }
        $setting->bkash = $request->bkash;
        $setting->nagad = $request->nagad;
        $setting->rocket = $request->rocket;
        $setting->bank_account = $request->bank_account;
        $setting->save();

        return redirect()->back()->with('success', 'Settings updated successfully!');
    }
}
