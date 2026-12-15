<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => env('ADMIN_EMAIL', 'admin@legoutroyal.ma')]);

        if (! $admin->exists) {
            $admin->fill([
                'name' => env('ADMIN_NAME', 'Administrateur'),
                'password' => env('ADMIN_PASSWORD', 'password'),
            ]);
        }

        $admin->is_admin = true;
        $admin->email_verified_at ??= now();
        $admin->save();
    }
}
