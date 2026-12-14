<?php

namespace Database\Seeders;

use App\Models\PageHero;
use Illuminate\Database\Seeder;

/**
 * Banners for the inner pages, with the approved Concept 03 mockup text.
 * Safe to re-run: only creates banners that are missing, so edits made in
 * the admin panel are kept.
 *
 *   php artisan db:seed --class=PageHeroSeeder
 */
class PageHeroSeeder extends Seeder
{
    public function run(): void
    {
        foreach (PageHero::PAGES as $page => $row) {
            PageHero::firstOrCreate(['page' => $page], collect($row)->except('name')->all());
        }
    }
}
