<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'company_name', 'value' => 'Bharat Enterprise CRM', 'group' => 'general', 'type' => 'text'],
            ['key' => 'company_email', 'value' => 'info@bharatcrm.in', 'group' => 'general', 'type' => 'email'],
            ['key' => 'company_phone', 'value' => '+91 98765 43210', 'group' => 'general', 'type' => 'text'],
            ['key' => 'company_logo', 'value' => null, 'group' => 'general', 'type' => 'file'],
            ['key' => 'currency', 'value' => 'INR', 'group' => 'general', 'type' => 'text'],
            ['key' => 'currency_symbol', 'value' => '₹', 'group' => 'general', 'type' => 'text'],
            ['key' => 'timezone', 'value' => 'Asia/Kolkata', 'group' => 'general', 'type' => 'text'],
            ['key' => 'language', 'value' => 'en', 'group' => 'general', 'type' => 'text'],
            ['key' => 'theme', 'value' => 'light', 'group' => 'general', 'type' => 'text'],
            ['key' => 'smtp_host', 'value' => 'smtp.gmail.com', 'group' => 'mail', 'type' => 'text'],
            ['key' => 'smtp_port', 'value' => '587', 'group' => 'mail', 'type' => 'number'],
            ['key' => 'smtp_username', 'value' => 'your_smtp_username', 'group' => 'mail', 'type' => 'text'],
            ['key' => 'smtp_password', 'value' => 'your_smtp_password', 'group' => 'mail', 'type' => 'password'],
            ['key' => 'smtp_encryption', 'value' => 'tls', 'group' => 'mail', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            Setting::query()->updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'group' => $setting['group'],
                    'type' => $setting['type'],
                ]
            );
        }
    }
}
