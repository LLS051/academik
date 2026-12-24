<?php

namespace App\Support;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Terms of use of the academy, written in resources/terms/terminos.md.
 */
class Terms
{
    /**
     * Change it when the text changes in an important way: every student will
     * have to accept the terms again.
     */
    public const VERSION = '2026-12-23';

    public static function html(): string
    {
        return Str::markdown(File::get(resource_path('terms/terminos.md')), ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }

    /**
     * Whether the user is a student who has not accepted the current version.
     */
    public static function arePendingFor(?User $user): bool
    {
        return $user?->role === UserRole::Student
            && $user->termsAcceptances()->where('version', self::VERSION)->doesntExist();
    }
}
