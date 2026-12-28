<?php
namespace App\Repository\Eloquent;

use Illuminate\Http\Response;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class ConfirmRepository implements RegisterResponseContract
{
public function toResponse($request)
{

    \Illuminate\Support\Facades\Auth::guard()->logout();
    $request->session()->regenerate();
    $request->session()->put('mobile_number',$request->input('mobile'));
    return $request->wantsJson()
        ? new Response('', 201)
        : redirect('/confirm')->with('mobile_number',$request['mobile']);
}
}
