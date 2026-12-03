<?php
// Register route files and throttle login attempts to reduce password guessing.
namespace App\Providers;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
class RouteServiceProvider extends ServiceProvider
{
    public const HOME='/dashboard';
    public function boot():void{
        RateLimiter::for('api',fn($request)=>Limit::perMinute(60)->by($request->user()?->id?:$request->ip()));
        RateLimiter::for('login',fn($request)=>Limit::perMinute(8)->by(strtolower($request->input('username','')).'|'.$request->ip()));
        $this->routes(function(){
            Route::middleware('web')->group(base_path('routes/web.php'));
            Route::middleware('api')->prefix('api')->group(base_path('routes/api.php'));
        });
    }
}