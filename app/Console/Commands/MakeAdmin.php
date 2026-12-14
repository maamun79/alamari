<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MakeAdmin extends Command
{
    protected $signature = 'aacc:admin {email} {--name=Administrator} {--password= : Leave empty to generate one}';
    protected $description = 'Create an admin user, or reset the password of an existing one';

    public function handle(): int
    {
        $password = $this->option('password') ?: Str::password(16, symbols: false);
        $user = User::updateOrCreate(
            ['email' => $this->argument('email')],
            ['name' => $this->option('name'), 'password' => Hash::make($password)]
        );
        $this->info(($user->wasRecentlyCreated ? 'Created' : 'Updated')." admin {$user->email}");
        if (! $this->option('password')) {
            $this->line("Password: $password");
            $this->warn('Store it safely and change it after signing in (My account).');
        }

        return self::SUCCESS;
    }
}
