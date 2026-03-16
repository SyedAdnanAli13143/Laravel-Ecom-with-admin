<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected SettingService $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    /**
     * Show settings form grouped by tabs.
     */
    public function index()
    {
        $settings = $this->settingService->all();

        return view('admin.settings', ['allSettings' => $settings]);
    }

    /**
     * Save settings using SettingService.
     */
    public function update(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png,jpg,gif|max:1024',
        ]);

        $groups = ['general', 'contact', 'email', 'shipping', 'payment'];

        foreach ($groups as $group) {
            if ($request->has($group)) {
                $data = $request->input($group, []);
                $this->settingService->setMany($data, $group);
            }
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $filename = uniqid() . '.' . $request->file('logo')->guessExtension();
            $request->file('logo')->move(public_path('uploads'), $filename);

            // Delete old logo if exists
            $oldLogo = $this->settingService->get('site_logo');
            if ($oldLogo) {
                $oldPath = public_path('uploads/' . $oldLogo);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $this->settingService->set('site_logo', $filename, 'general');
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            $filename = 'favicon_' . uniqid() . '.' . $request->file('favicon')->guessExtension();
            $request->file('favicon')->move(public_path('uploads'), $filename);

            // Delete old favicon if exists
            $oldFavicon = $this->settingService->get('site_favicon');
            if ($oldFavicon) {
                $oldPath = public_path('uploads/' . $oldFavicon);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $this->settingService->set('site_favicon', $filename, 'general');
        }

        return redirect()->route('admin.settings')
            ->with('success', 'Settings saved successfully.');
    }
}
