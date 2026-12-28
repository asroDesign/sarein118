<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Config;
class CustomPassportProvider
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $params=$request->all();
        if (array_key_exists('provider',$params))
        {
            Config::set('auth.guards.api.provider',$params['provider']);
        }
        return $next($request);
    }
}
