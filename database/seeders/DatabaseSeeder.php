<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\StoreSetting;
use App\Models\User;
use App\Support\StoreDefaults;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default store admin account (change password after first login in /admin/settings)
        User::query()->firstOrCreate(
            ['email' => 'admin@arogyasevamedical.in'],
            [
                'name' => 'Store Administrator',
                'password' => Hash::make('Admin@12345'),
            ]
        );

        $defaults = StoreDefaults::data();

        // Seed store settings only if empty
        if (StoreSetting::query()->count() === 0) {
            $settingKeys = [
                'name', 'tagline', 'website', 'proposal_watermark',
                'hero_title', 'hero_lead', 'licences', 'holder', 'gstin',
                'pharmacist', 'qualification', 'registration', 'registration_valid_till',
                'photo', 'pharmacist_note', 'address', 'phone', 'whatsapp',
                'email', 'hours', 'delivery_note', 'hospital', 'updated_on',
                'update_schedule', 'stock_report_url', 'counter_qr_notice',
            ];

            foreach ($settingKeys as $key) {
                StoreSetting::setValue($key, $defaults[$key] ?? '');
            }
        }

        // Seed medicines only if empty
        if (Medicine::query()->count() === 0) {
            foreach ($defaults['medicines'] as $row) {
                [$brand, $generic, $manufacturer, $pack, $mrp, $ptr, $ptc, $available, $category] = $row;
                Medicine::query()->create([
                    'brand' => $brand,
                    'generic' => $generic,
                    'manufacturer' => $manufacturer,
                    'pack' => $pack,
                    'mrp' => $mrp,
                    'ptr' => $ptr,
                    'ptc' => $ptc,
                    'available' => $available,
                    'category' => $category,
                ]);
            }
        }
    }
}
