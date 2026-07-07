<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all()->pluck('value', 'key')->toArray();

        return view('dashboard.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'home_image' => ['nullable', 'file'],
            'volunteer_image' => ['nullable', 'file', 'max:2048'],
            'logo' => ['nullable', 'file', 'max:2048'],
            'login_icon' => ['nullable', 'file', 'max:2048'],
        ]);

        foreach (['home_image', 'volunteer_image', 'logo', 'login_icon'] as $field) {
            if ($request->hasFile($field)) {
                $directory = storage_path('app/public/uploads');
                if (!file_exists($directory)) {
                    mkdir($directory, 0755, true);
                }
                $path = $request->file($field)->store('uploads', 'public');
                SiteSetting::updateOrCreate(['key' => $field], ['value' => $path]);
            }
        }

        return redirect()->route('dashboard.index')->with('status', 'Images updated successfully.');
    }
}
