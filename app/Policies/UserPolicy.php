<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    /**
     * The super admin manages every account; admins only manage students.
     */
    public function update(User $user, User $account): bool
    {
        return in_array($account->role, self::manageableRoles($user), true);
    }

    /**
     * Roles the user can give to an account.
     *
     * @return list<UserRole>
     */
    public static function manageableRoles(User $user): array
    {
        return match ($user->role) {
            UserRole::SuperAdmin => UserRole::cases(),
            UserRole::Admin => [UserRole::Student],
            UserRole::Student => [],
        };
    }
}
