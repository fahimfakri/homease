<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Roles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the admin account from ADMIN_EMAIL / ADMIN_PASSWORD env keys.
     */
    public function run(): void
    {
        $email = config('seeder.admin_email', env('ADMIN_EMAIL'));
        $password = config('seeder.admin_password', env('ADMIN_PASSWORD'));

        $validator = Validator::make([
            'email' => $email,
            'password' => $password,
        ], [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            $this->command?->warn('Skipping admin user: set ADMIN_EMAIL and ADMIN_PASSWORD in your .env file.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'HomeEase Admin',
                'password' => Hash::make($password),
                'role' => Roles::ADMIN,
            ],
        );

        $this->command?->info("Admin user created: {$email}");
    }
}
