<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        if ($request->wantsJson()) {
            return response()->json(['two_factor' => false]);
        }

        // Admin ke dashboard admin, user biasa ke beranda.
        return redirect()->route(
            $request->user()->hasRole('admin') ? 'admin.dashboard' : 'dashboard'
        );
    }
}