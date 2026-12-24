<?php

namespace Database\Seeders;

use App\Enums\DemoExperience;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoUserSeeder extends Seeder
{
    /**
     * Create or refresh the demo accounts. It is safe to run repeatedly.
     */
    public function run(): void
    {
        $isLocal = app()->environment('local', 'testing');

        foreach ($isLocal ? DemoExperience::cases() : [DemoExperience::Student] as $experience) {
            $profile = $experience->profile();

            User::query()
                ->firstOrNew(['email' => $profile['email']])
                ->forceFill([
                    'name' => $profile['name'],
                    'role' => $experience->role(),
                    'job_title' => $profile['title'],
                    'password' => ($isLocal ? config('demo.password') : null) ?: Str::random(40),
                    'email_verified_at' => now(),
                    'is_demo' => $experience === DemoExperience::Student,
                ])
                ->save();
        }

        User::query()
            ->where('email', DemoExperience::Student->profile()['email'])
            ->whereNull('national_id')
            ->update(['national_id' => '0011205980001A', 'phone' => '50588452210']);
    }
}
