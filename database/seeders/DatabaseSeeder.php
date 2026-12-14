<?php

namespace Database\Seeders;

use App\Models\{HeroSlide, Setting};
use Illuminate\Database\Seeder;

/**
 * Initial content, taken from the AACC company profile via the approved
 * Concept 03 mockup (database/seeders/data/content.json).
 * Run once on an empty database; the admin panel manages content afterwards.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $d = json_decode(file_get_contents(__DIR__.'/data/content.json'), true);

        Setting::put(collect($d['settings'])->except(PageTextSeeder::KEYS)->all());
        $this->call(PageTextSeeder::class);

        foreach ($d['hero'] as $i => $row) {
            HeroSlide::create($row + ['sort' => $i + 1]);
        }
        $this->call([PageHeroSeeder::class, ServiceSeeder::class]);
        $this->call([ManpowerSeeder::class, ClientSeeder::class, FeatureSeeder::class]);

        $this->call(AdminSeeder::class);
    }
}
