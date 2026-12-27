<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminSettingsController extends Controller
{
    private const FIELDS = [
        'company_name' => ['required', 'string', 'max:160'],
        'phone' => ['nullable', 'string', 'max:40'],
        'email' => ['nullable', 'email', 'max:190'],
        'whatsapp_number' => ['nullable', 'string', 'max:40'],
        'head_office' => ['nullable', 'string', 'max:250'],
        'branch_office' => ['nullable', 'string', 'max:250'],
        'working_hours' => ['nullable', 'string', 'max:160'],
        'footer_tagline' => ['nullable', 'string', 'max:250'],
        'facebook_url' => ['nullable', 'url', 'max:500'],
        'instagram_url' => ['nullable', 'url', 'max:500'],
        'linkedin_url' => ['nullable', 'url', 'max:500'],
        'youtube_url' => ['nullable', 'url', 'max:500'],
        'default_seo_title' => ['nullable', 'string', 'max:200'],
        'default_seo_description' => ['nullable', 'string', 'max:320'],
        'default_og_image' => ['nullable', 'url', 'max:500'],
    ];

    public function index(): View
    {
        $settings = WebsiteSetting::pluck('value', 'key')->all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(self::FIELDS);

        foreach ($data as $key => $value) {
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget('website_settings');
        return back()->with('success', 'Website settings saved.');
    }
}
