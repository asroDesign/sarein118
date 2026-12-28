<?php

namespace App\Repository\Eloquent;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * @param  $request
     * @return mixed
     */
    public function toResponse($request)
    {
        $home = auth()->user()->is_admin ? '/dashboard' : '/user/dashboard';
//        $home='/dashboard';
        return redirect()->intended($home);
    }
}
