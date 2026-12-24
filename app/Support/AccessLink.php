<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

/**
 * Personal link where a user chooses their own password. It lasts a week and
 * stops working as soon as the password changes.
 */
class AccessLink
{
    public const DAYS = 7;

    public static function for(User $user): string
    {
        return URL::temporarySignedRoute('access-link', now()->addDays(self::DAYS), [
            'user' => $user->id,
            'key' => self::key($user),
        ]);
    }

    public static function isValid(Request $request, User $user): bool
    {
        return $request->hasValidSignature() && hash_equals(self::key($user), $request->string('key')->value());
    }

    private static function key(User $user): string
    {
        return substr(hash_hmac('sha256', $user->password, (string) config('app.key')), 0, 24);
    }
}
