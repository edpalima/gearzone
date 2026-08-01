<?php

namespace App\Actions\Fortify;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Fortify;

class AuthenticateUser implements LoginResponse
{
    public function toResponse($request): RedirectResponse
    {
        $user = $request->user();

        if ($user?->role === 'admin') {
            return redirect()->intended('/admin');
        }

        if ($user?->role === 'staff') {
            return redirect()->intended('/staff');
        }

        return redirect()->intended('/customer');
    }
}
