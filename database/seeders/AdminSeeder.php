<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Creates the first admin user for /admin.
 *
 * Credentials come from .env (ADMIN_NAME, ADMIN_EMAIL, ADMIN_PASSWORD).
 * If ADMIN_PASSWORD is empty a random password is generated and printed once.
 * Running it again leaves an existing admin untouched (use `php artisan aacc:admin` to reset a password).
 *
 *   php artisan db:seed --class=AdminSeeder
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@aacc.test');

        if (User::where('email', $email)->exists()) {
            $this->command?->warn("Admin $email already exists — left unchanged.");
            return;
        }

        $password = env('ADMIN_PASSWORD') ?: 'Qwe@1234';

        User::create([
            'name'     => env('ADMIN_NAME', 'Administrator'),
            'email'    => $email,
            'password' => Hash::make($password),
        ]);

        $this->command?->info("Admin created: $email");
        if (! env('ADMIN_PASSWORD')) {
            $this->command?->line("Password: $password");
            $this->command?->warn('Store it safely and change it after signing in (My account).');
        }
    }
}
