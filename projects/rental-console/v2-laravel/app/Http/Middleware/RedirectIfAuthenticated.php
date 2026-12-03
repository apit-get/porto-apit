<?php
// Redirect an already signed-in user to the dashboard.
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class RedirectIfAuthenticated { public function handle(Request $request,Closure $next,...$guards){ foreach($guards as $guard)if(Auth::guard($guard)->check())return redirect()->route('dashboard'); return $next($request); } }