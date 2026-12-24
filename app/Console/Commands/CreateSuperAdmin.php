<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\AccessLink;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

#[Signature('academy:create-super-admin {name} {email}')]
#[Description('Create a super admin and show the link to choose their password')]
class CreateSuperAdmin extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $data = ['name' => $this->argument('name'), 'email' => Str::lower($this->argument('email'))];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User;
        $user->forceFill([
            ...$data,
            'role' => UserRole::SuperAdmin,
            'password' => Str::random(40),
            'email_verified_at' => now(),
        ])->save();

        $this->info('Enlace para elegir la contraseña:');
        $this->line(AccessLink::for($user));

        return self::SUCCESS;
    }
}
