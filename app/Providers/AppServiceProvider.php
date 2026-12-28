<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Broadcasts are optional. A partially configured Pusher connection must
        // not break persistence, including when Laravel loads cached config.
        if (config('broadcasting.default') === 'pusher') {
            $pusher = config('broadcasting.connections.pusher', []);
            foreach (['key', 'secret', 'app_id', 'options.cluster'] as $key) {
                $value = data_get($pusher, $key);
                if (!is_string($value) || trim($value) === '') {
                    config(['broadcasting.default' => 'null']);
                    break;
                }
            }
        }

        if(env('APP_HTTPS')) {
            \URL::forceScheme('https');
            $this->app['request']->server->set('HTTPS','on');
        }
        Schema::defaultStringLength(191);
        Paginator::useBootstrap();
        if(!app()->runningInConsole()) {
            // create symlink storage
            if (!is_link(public_path('files'))) {
                if (!windows_os()) {
//                    symlink(storage_path(), public_path('storage'));
                } else {
                    Artisan::call("storage:link", []);
                }
            }
        }
    }
}
