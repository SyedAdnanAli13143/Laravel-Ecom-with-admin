<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name', 'value' => 'Anabiya Collections', 'group' => 'general'],
            ['key' => 'site_logo', 'value' => '', 'group' => 'general'],
            ['key' => 'currency', 'value' => 'PKR', 'group' => 'general'],
            ['key' => 'currency_symbol', 'value' => 'Rs.', 'group' => 'general'],

            // Contact
            ['key' => 'contact_email', 'value' => 'info@anabiyacollections.com', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+92 300 0000000', 'group' => 'contact'],
            ['key' => 'contact_address', 'value' => 'Pakistan', 'group' => 'contact'],
            ['key' => 'facebook_url', 'value' => 'https://www.facebook.com/people/Anabiya-collections/100064051421031/', 'group' => 'contact'],
            ['key' => 'instagram_url', 'value' => 'https://www.instagram.com/anabiya_collecti', 'group' => 'contact'],
            ['key' => 'youtube_url', 'value' => 'https://www.youtube.com/@anabiyacollection7506', 'group' => 'contact'],
            ['key' => 'whatsapp_number', 'value' => '+923000000000', 'group' => 'contact'],

            // Shipping
            ['key' => 'shipping_cost', 'value' => '200', 'group' => 'shipping'],
            ['key' => 'free_shipping_threshold', 'value' => '5000', 'group' => 'shipping'],

            // Payment
            ['key' => 'cod_enabled', 'value' => '1', 'group' => 'payment'],

            // Email / SMTP
            ['key' => 'smtp_host', 'value' => '', 'group' => 'email'],
            ['key' => 'smtp_port', 'value' => '587', 'group' => 'email'],
            ['key' => 'smtp_username', 'value' => '', 'group' => 'email'],
            ['key' => 'smtp_password', 'value' => '', 'group' => 'email'],
            ['key' => 'smtp_from_email', 'value' => '', 'group' => 'email'],
            ['key' => 'smtp_from_name', 'value' => 'Anabiya Collections', 'group' => 'email'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'group' => $setting['group']]
            );
        }
    }
}
