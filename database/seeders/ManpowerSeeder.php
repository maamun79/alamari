<?php

namespace Database\Seeders;

use App\Models\ManpowerGroup;
use Illuminate\Database\Seeder;

/**
 * Manpower categories and roles from the approved Concept 03 mockup (content.json).
 * Safe to re-run: a category that already exists (matched on slug) is left
 * untouched, roles included, so edits made in the admin panel are kept.
 *
 *   php artisan db:seed --class=ManpowerSeeder
 */
class ManpowerSeeder extends Seeder
{
    public function run(): void
    {
        $groups = json_decode(file_get_contents(__DIR__.'/data/content.json'), true)['manpower'];

        foreach ($groups as $i => $g) {
            $group = ManpowerGroup::firstOrCreate(
                ['slug' => $g['slug']],
                ['title' => $g['title'], 'image' => $g['image'], 'sort' => $i + 1]
            );
            if ($group->wasRecentlyCreated) {
                foreach ($g['roles'] as $j => $r) {
                    $group->roles()->create($r + ['sort' => $j + 1]);
                }
            }
        }
    }
}
