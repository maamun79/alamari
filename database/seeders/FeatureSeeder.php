<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Seeder;

/**
 * "Why choose AACC" points from the approved Concept 03 mockup (content.json).
 * Safe to re-run: matches on title and only creates points that are missing.
 *
 *   php artisan db:seed --class=FeatureSeeder
 */
class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        $features = json_decode(file_get_contents(__DIR__.'/data/content.json'), true)['features'];

        foreach ($features as $i => $row) {
            Feature::firstOrCreate(['title' => $row['title']], $row + ['sort' => $i + 1]);
        }
    }
}
