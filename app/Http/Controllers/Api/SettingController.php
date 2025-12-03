<?php

namespace App\Http\Controllers\Api;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingController extends BaseController
{
    public function index(Request $request)
    {
        $query = Setting::query();

        // Filter by group
        if ($request->has('group')) {
            $query->where('group', $request->group);
        }

        $settings = $query->orderBy('group')->orderBy('key')->get();

        return $this->success($settings);
    }

    public function show(string $key)
    {
        $setting = Setting::where('key', $key)->firstOrFail();
        return $this->success($setting);
    }

    public function update(Request $request, string $key)
    {
        $setting = Setting::where('key', $key)->firstOrFail();

        // Handle file upload for image type
        if ($setting->type === 'image' && $request->hasFile('value')) {
            $request->validate([
                'value' => 'required|image|max:2048', // 2MB max
            ]);

            // Delete old file if exists
            if ($setting->value) {
                Storage::disk('public')->delete($setting->value);
            }

            $file = $request->file('value');
            $path = $file->store('settings', 'public');
            $setting->value = $path;
        } else {
            $request->validate([
                'value' => 'required',
            ]);
            $setting->value = $request->value;
        }

        $setting->save();

        return $this->success($setting, 'Setting updated successfully');
    }

    public function updateBulk(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
        ]);

        foreach ($request->settings as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if ($setting && $setting->type !== 'image') { // Skip image types in bulk update
                $setting->value = $value;
                $setting->save();
            }
        }

        return $this->success(null, 'Settings updated successfully');
    }

    public function getByGroup(string $group)
    {
        $settings = Setting::getByGroup($group);
        return $this->success($settings);
    }
}
