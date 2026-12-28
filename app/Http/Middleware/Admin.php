<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @param  string|null $guard
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
//        auth('admin')->loginUsingId(11);
        if (auth()->check() && auth()->user()->is_admin == 1) {

            return $next($request);
        }
        else{
            $roles=Auth::user()->role();
            abort_if(!$roles,403,'شما دسترسی لازم برای این بخش را ندارید');
//            $role_id=json_decode($roles->role_id);
            if ($roles==='consultant')
            {
                return $next($request);
            }
            else{
                return redirect()->route('user.panel');
            }
        }
        return redirect()->route('user.panel');

    }
}
