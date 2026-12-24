<?php

namespace App\Http\Controllers;

use App\Enums\DemoExperience;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class DemoExperienceController extends Controller
{
    /**
     * Sign in as the chosen demo account and open its dashboard.
     */
    public function __invoke(Request $request, DemoExperience $experience): RedirectResponse
    {
        abort_unless($experience->isPublic(), 404);

        $user = User::query()
            ->where('email', $experience->profile()['email'])
            ->where('role', $experience->role())
            ->first();

        if ($user === null) {
            throw ValidationException::withMessages([
                'demo' => 'Las cuentas de demostración no están creadas. Ejecuta el seeder DemoUserSeeder.',
            ]);
        }

        Auth::login($user);

        $request->session()->regenerate();

        return to_route($user->role->homeRouteName());
    }
}
