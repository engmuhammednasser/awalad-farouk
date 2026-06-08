<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => StoreSetting::orderBy('group')->orderBy('key')->get()->keyBy('key'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'store_name' => ['nullable', 'string', 'max:255'],
            'store_phone' => ['nullable', 'string', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:255'],
            'whatsapp_order_template' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string'],
        ]);

        foreach ($data as $key => $value) {
            StoreSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'type' => str_contains($key, 'template') || str_contains($key, 'description') ? 'textarea' : 'text',
                    'group' => str_starts_with($key, 'whatsapp') ? 'whatsapp' : (str_starts_with($key, 'seo') ? 'seo' : 'store'),
                ]
            );
        }

        return back()->with('status', 'تم حفظ الإعدادات.');
    }
}
