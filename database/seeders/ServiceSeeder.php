<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * The 13 services from the approved Concept 03 mockup (content.json).
 * Safe to re-run: matches on slug and only creates services that are missing,
 * so edits made later in the admin panel are never overwritten.
 *
 *   php artisan db:seed --class=ServiceSeeder
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = json_decode(file_get_contents(__DIR__.'/data/content.json'), true)['services'];

        foreach ($services as $i => $row) {
            Service::firstOrCreate(
                ['slug' => $row['slug']],
                $row + ['sort' => $i + 1, 'is_active' => true]
            );
        }
    }
}
