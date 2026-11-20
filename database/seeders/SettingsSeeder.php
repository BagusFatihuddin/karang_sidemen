<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Seed settings.
     */
    public function run(): void
    {
        $keys = [
            'village_name',
            'tagline',
            'global_whatsapp',
            'cloudinary_api_key',
            'cloudinary_api_secret',
            'cloudinary_cloud_name',
            'social_instagram',
            'social_facebook',
            'social_tiktok',
            'google_maps_embed_url',
            'homepage_hero_eyebrow' => 'Desa wisata, bukan satu spot',
            'homepage_hero_title_line_1' => 'Karang',
            'homepage_hero_title_line_2' => 'Sidemen',
        ];

        foreach ($keys as $key => $value) {
            // If $key is numeric, use $value as key, empty string as default value
            if (is_numeric($key)) {
                $key = $value;
                $value = '';
            }

            Setting::query()->updateOrCreate(
                [
                    'key' => $key,
                ],
                [
                    'value' => $value,
                    'updated_at' => now(),
                ]
            );
        }
    }
}