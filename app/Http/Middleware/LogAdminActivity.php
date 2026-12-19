<?php
namespace App\Http\Middleware;
use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
/** Enregistre chaque action de modification faite dans l'administration (sans les données saisies). */
class LogAdminActivity {
    public function handle(Request $request, Closure $next) {
        $response = $next($request);
        if (!in_array($request->method(), ['GET', 'HEAD', 'OPTIONS']) && $request->user()) {
            ActivityLog::record($request->method() . ' ' . ($request->route()?->getName() ?? $request->path()), 'HTTP ' . $response->getStatusCode() . ' · /' . $request->path());
        }
        return $response;
    }
}
