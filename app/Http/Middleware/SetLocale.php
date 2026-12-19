<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class SetLocale {
    public function handle(Request $request, Closure $next) {
        app()->setLocale('fr');
        \Carbon\Carbon::setLocale('fr');
        return $next($request);
    }
}
