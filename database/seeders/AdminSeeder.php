<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Create the super admin of the sample site. Its password is publicly known, so
     * it is only created where the demo is enabled. An existing account is left
     * untouched, which keeps a password changed later.
     */
    public function run(): void
    {
        $email = 'garymejia@colibrini.com';

        if (! config('demo.quick_access') || User::query()->where('email', $email)->exists()) {
            return;
        }

        (new User)->forceFill([
            'name' => 'Gary Mejia',
            'email' => $email,
            'role' => UserRole::SuperAdmin,
            'password' => 'password',
            'email_verified_at' => now(),
        ])->save();
    }
}
