<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

/**
 * Client logos from the approved Concept 03 mockup (content.json).
 * Safe to re-run: matches on name and only creates clients that are missing.
 *
 *   php artisan db:seed --class=ClientSeeder
 */
class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = json_decode(file_get_contents(__DIR__.'/data/content.json'), true)['clients'];

        foreach ($clients as $i => $row) {
            Client::firstOrCreate(['name' => $row['name']], $row + ['sort' => $i + 1, 'is_active' => true]);
        }
    }
}
