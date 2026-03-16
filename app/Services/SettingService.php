<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;

class SettingService
{
    protected array $settings = [];

    // Keys that should be encrypted in the database
    protected array $encryptedKeys = ['gmail_app_password'];

    public function __construct()
    {
        $this->settings = Cache::remember('site_settings', 3600, function () {
            try {
                $settings = Setting::pluck('value', 'key')->toArray();
                // Decrypt sensitive values
                foreach ($this->encryptedKeys as $key) {
                    if (!empty($settings[$key])) {
                        try {
                            $settings[$key] = Crypt::decryptString($settings[$key]);
                        } catch (\Exception $e) {
                            // Value may not be encrypted yet (legacy data)
                        }
                    }
                }
                return $settings;
            } catch (\Exception $e) {
                return [];
            }
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->settings[$key] ?? $default;
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        $storeValue = $value;
        if (in_array($key, $this->encryptedKeys) && !empty($value)) {
            $storeValue = Crypt::encryptString($value);
        }

        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $storeValue, 'group' => $group]
        );
        $this->clearCache();
    }

    public function setMany(array $data, string $group = 'general'): void
    {
        foreach ($data as $key => $value) {
            $storeValue = $value ?? '';
            if (in_array($key, $this->encryptedKeys) && !empty($value)) {
                $storeValue = Crypt::encryptString($value);
            }

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $storeValue, 'group' => $group]
            );
        }
        $this->clearCache();
    }

    public function all(): array
    {
        return $this->settings;
    }

    public function clearCache(): void
    {
        Cache::forget('site_settings');
        try {
            $settings = Setting::pluck('value', 'key')->toArray();
            foreach ($this->encryptedKeys as $key) {
                if (!empty($settings[$key])) {
                    try {
                        $settings[$key] = Crypt::decryptString($settings[$key]);
                    } catch (\Exception $e) {
                        // Legacy unencrypted value
                    }
                }
            }
            $this->settings = $settings;
        } catch (\Exception $e) {
            $this->settings = [];
        }
    }
}
