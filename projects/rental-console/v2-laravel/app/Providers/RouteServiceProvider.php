<?php
// Throttle login attempts separately to reduce password guessing.
namespace App\Providers;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
class RouteServiceProvider extends ServiceProvider
{
    public const HOME='/dashboard';
    public function boot():void{
        RateLimiter::for('api',fn($request)=>Limit::perMinute(60)->by($request->user()?->id?:$request->ip()));
        RateLimiter::for('login',fn($request)=>Limit::perMinute(8)->by(strtolower($request->input('username','')).'|'.$request->ip()));
    }
}