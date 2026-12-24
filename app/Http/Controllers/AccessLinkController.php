<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AccessLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class AccessLinkController extends Controller
{
    /**
     * Take the owner of an access link to the screen to choose a password.
     */
    public function __invoke(Request $request, User $user): RedirectResponse
    {
        if (! AccessLink::isValid($request, $user)) {
            return to_route('login')->with('status', 'Este enlace venció o ya se usó. Pedile uno nuevo a la academia.');
        }

        return to_route('password.reset', ['token' => Password::createToken($user), 'email' => $user->email]);
    }
}
