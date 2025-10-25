<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display all settings.
     */
    public function index(Request $request)
    {
        $settings = Setting::all()->map(function ($setting) {
            return [
                'key' => $setting->key,
                'value' => $this->castValue($setting->value, $setting->type),
                'group' => $setting->group,
                'type' => $setting->type,
            ];
        });

        return response()->json([
            'data' => $settings,
        ]);
    }

    /**
     * Get settings by group.
     */
    public function getByGroup(string $group)
    {
        $settings = Setting::where('group', $group)->get()->map(function ($setting) {
            return [
                'key' => $setting->key,
                'value' => $this->castValue($setting->value, $setting->type),
                'group' => $setting->group,
                'type' => $setting->type,
            ];
        });

        return response()->json([
            'data' => $settings,
        ]);
    }

    /**
     * Update a single setting.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string',
            'value' => 'required',
            'group' => 'nullable|string',
            'type' => 'nullable|string|in:text,textarea,number,boolean,json',
        ]);

        $setting = Setting::set(
            $validated['key'],
            $validated['value'],
            $validated['group'] ?? 'general',
            $validated['type'] ?? 'text'
        );

        // Log activity
        ActivityLog::log('update', $setting, 'Updated setting: ' . $validated['key']);

        return response()->json([
            'message' => 'Setting updated successfully',
            'setting' => $setting,
        ]);
    }

    /**
     * Update multiple settings at once.
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'settings' => 'required|array',
        ]);

        $updated = [];

        // Frontend sends settings as key-value pairs: {site_name: 'value', admin_email: 'value'}
        foreach ($validated['settings'] as $key => $value) {
            // Find existing setting to get group and type
            $existing = Setting::where('key', $key)->first();

            $setting = Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => is_array($value) ? json_encode($value) : $value,
                    'group' => $existing?->group ?? 'general',
                    'type' => $existing?->type ?? $this->detectType($value),
                ]
            );

            $updated[] = $setting;
        }

        // Log activity
        ActivityLog::log('update', null, 'Bulk updated ' . count($updated) . ' settings');

        return response()->json([
            'message' => count($updated) . ' settings updated successfully',
            'data' => $updated,
        ]);
    }

    /**
     * Auto-detect value type.
     */
    private function detectType($value)
    {
        if (is_bool($value)) {
            return 'boolean';
        }
        if (is_numeric($value)) {
            return 'number';
        }
        if (is_array($value)) {
            return 'json';
        }
        if (strlen($value) > 255) {
            return 'textarea';
        }
        return 'text';
    }

    /**
     * Cast value based on type.
     */
    private function castValue($value, $type)
    {
        return match ($type) {
            'boolean' => (bool) $value,
            'number' => is_numeric($value) ? (float) $value : $value,
            'json' => json_decode($value, true),
            default => $value,
        };
    }
}
