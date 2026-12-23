<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function edit()
    {
        $groups = config('site.groups');
        $values = SiteSetting::query()->pluck('value', 'key');

        return view('admin.settings.edit', compact('groups', 'values'));
    }

    public function update(Request $request)
    {
        $fields = Site::fields();
        $rules = [];

        foreach ($fields as $key => $field) {
            $rules[$key] = match ($field['type']) {
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
                'email' => ['nullable', 'email', 'max:255'],
                'url' => ['nullable', 'url', 'max:500'],
                'textarea' => ['nullable', 'string', 'max:5000'],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        $rules['site_name'] = ['required', 'string', 'max:255'];

        $validated = $request->validate($rules, [], collect($fields)->map(fn ($f) => $f['label'])->all());

        $order = 0;

        foreach ($fields as $key => $field) {
            $order++;
            $setting = SiteSetting::firstOrNew(['key' => $key]);
            $setting->fill([
                'group' => $field['group'],
                'label' => $field['label'],
                'type' => $field['type'],
                'sort_order' => $order,
            ]);

            if ($field['type'] === 'image') {
                if ($request->boolean("remove_{$key}") && $setting->value) {
                    Storage::disk('public')->delete($setting->value);
                    $setting->value = null;
                }

                if ($request->hasFile($key)) {
                    if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                        Storage::disk('public')->delete($setting->value);
                    }

                    $setting->value = $request->file($key)->store('settings', 'public');
                }
            } else {
                $setting->value = $validated[$key] ?? null;
            }

            $setting->save();
        }

        Site::flush();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Configuración guardada correctamente.');
    }
}
