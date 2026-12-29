<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->renderable(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e,$request) {
            if (!$request->isMethod('GET') || $request->expectsJson() || $request->is('api/*','dashboard/*','user/*','files/*','estate/*','reset-password/*')) return;
            $path='/'.trim($request->decodedPath(),'/');
            if ($path==='/' || mb_strlen($path)>180 || !preg_match('~^/[\pL\pN/_\-\.\x{200C}]+$~uD',$path)
                || preg_match('~//|\.\.|[a-zA-Z0-9]{32,}~',$path)) return;
            try {
                $paths=\Illuminate\Support\Facades\DB::table('estate_paths');
                $row=(clone $paths)->where('source',$path)->first();
                if ($row) {
                    $paths->where('id',$row->id)->increment('hits',1,['updated_at'=>now()]);
                    if ($row->target && substr($row->target,0,2)!=='//' && $row->target!==$path) return redirect($row->target,301);
                } elseif ($paths->count()<5000) {
                    $paths->insertOrIgnore(['source'=>$path,'hits'=>1,'created_at'=>now(),'updated_at'=>now()]);
                }
            } catch (\Illuminate\Database\QueryException $ignored) {
                // A database outage or pending migration must not turn a 404 into a 500.
            }
        });
    }
}
