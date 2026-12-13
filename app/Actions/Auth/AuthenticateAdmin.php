<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthenticateAdmin
{
    public function __invoke(Request $request): ?User
    {
        $user = User::where('email', $request->string('email')->toString())->first();

        if ($user && Hash::check($request->string('password')->toString(), $user->password) && $user->isAdmin()) {
            return $user;
        }

        return null;
    }
}
