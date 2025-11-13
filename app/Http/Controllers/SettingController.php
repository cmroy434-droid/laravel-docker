<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::firstOrCreate([]);
        return view('settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'audit_mode' => ['required','boolean'],
            'simulate_insecure_endpoint' => ['required','boolean'],
        ]);
        $setting = Setting::firstOrCreate([]);
        $setting->update($data);
        return back()->with('status','Settings updated');
    }
}
