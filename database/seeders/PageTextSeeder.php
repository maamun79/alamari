<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * The admin "Page text" screen (homepage, About and Manpower text) from the
 * approved Concept 03 mockup (content.json). Company & contact details are not touched.
 * Safe to re-run: only fills fields that are still empty, so edits made in
 * the admin panel are kept.
 *
 *   php artisan db:seed --class=PageTextSeeder
 */
class PageTextSeeder extends Seeder
{
    public const KEYS = ['intro', 'intro_2', 'intro_3', 'intro_4', 'mission', 'vision', 'expertise', 'manpower_note'];

    public function run(): void
    {
        $settings = json_decode(file_get_contents(__DIR__.'/data/content.json'), true)['settings'];
        $current = Setting::pluck('value', 'key');

        Setting::put(collect(self::KEYS)
            ->filter(fn ($k) => blank($current[$k] ?? null))
            ->mapWithKeys(fn ($k) => [$k => $settings[$k]])
            ->all());
    }
}
