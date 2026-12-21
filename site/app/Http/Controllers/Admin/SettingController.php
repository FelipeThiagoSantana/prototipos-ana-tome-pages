<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(?string $group = null): View
    {
        $group ??= array_key_first(Setting::GROUPS);
        abort_unless(array_key_exists($group, Setting::GROUPS), 404);

        return view('admin.settings.edit', [
            'group' => $group,
            'groups' => Setting::GROUPS,
            'settings' => Setting::where('group', $group)->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        abort_unless(array_key_exists($group, Setting::GROUPS), 404);

        $settings = Setting::where('group', $group)->get()->keyBy('key');

        $request->validate([
            'values' => ['array'],
            'values.*' => ['nullable', 'string', 'max:5000'],
            'files' => ['array'],
            'files.*' => ['nullable', 'image', 'max:4096'],
        ]);

        foreach ($settings as $key => $setting) {
            if ($setting->type === 'image') {
                if ($request->hasFile("files.$key")) {
                    $setting->value = $request->file("files.$key")->store('site', 'public');
                }
            } elseif ($request->has("values.$key")) {
                $setting->value = $request->input("values.$key");
            }
            $setting->save();
        }

        return back()->with('flash.banner', 'Textos atualizados.');
    }
}
