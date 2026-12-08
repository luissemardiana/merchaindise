<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::orderBy('setting_key')->get();

        return view('admin.settings.index', compact('settings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'setting_key' => ['required', 'string', 'max:80', 'regex:/^[a-z0-9_]+$/'],
            'setting_value' => ['required', 'string'],
        ], [
            'setting_key.regex' => 'Key hanya boleh berisi huruf kecil, angka, dan underscore (_).',
        ]);

        SiteSetting::updateOrCreate(
            ['setting_key' => $validated['setting_key']],
            ['setting_value' => $validated['setting_value']]
        );

        return back()->with('success', "Pengaturan \"{$validated['setting_key']}\" berhasil disimpan.");
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string'],
        ]);

        foreach ($validated['settings'] as $key => $value) {
            SiteSetting::updateOrCreate(
                ['setting_key' => (string) $key],
                ['setting_value' => trim((string) ($value ?? ''))]
            );
        }

        return back()->with('success', 'Pengaturan situs berhasil diperbarui.');
    }

    public function destroy(string $settingKey): RedirectResponse
    {
        SiteSetting::where('setting_key', $settingKey)->delete();

        return back()->with('success', "Pengaturan \"{$settingKey}\" berhasil dihapus.");
    }
}
