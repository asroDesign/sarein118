<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Providers\AppServiceProvider;
use Illuminate\Broadcasting\Broadcasters\NullBroadcaster;
use Illuminate\Support\Facades\Broadcast;
class BroadcastConfigurationTest extends TestCase
{
    public function test_incomplete_pusher_configuration_uses_null_broadcaster()
    {
        foreach (['key','secret','app_id','options.cluster'] as $missing) {
            $settings=['driver'=>'pusher','key'=>'test-key','secret'=>'test-secret','app_id'=>'test-app','options'=>['cluster'=>'eu']];
            data_set($settings,$missing,null);
            config(['broadcasting.default'=>'pusher','broadcasting.connections.pusher'=>$settings]);
            (new AppServiceProvider($this->app))->boot();
            $this->assertSame('null',config('broadcasting.default'));
            $this->assertInstanceOf(NullBroadcaster::class,Broadcast::connection());
            Broadcast::connection()->broadcast(['test'], 'test', []);
        }
    }
    public function test_valid_pusher_configuration_and_other_drivers_are_preserved()
    {
        config(['broadcasting.default'=>'pusher','broadcasting.connections.pusher'=>['key'=>'test','secret'=>'test','app_id'=>'test','options'=>['cluster'=>'eu']]]);
        (new AppServiceProvider($this->app))->boot();
        $this->assertSame('pusher',config('broadcasting.default'));
        config(['broadcasting.default'=>'redis']);
        (new AppServiceProvider($this->app))->boot();
        $this->assertSame('redis',config('broadcasting.default'));
    }
}
