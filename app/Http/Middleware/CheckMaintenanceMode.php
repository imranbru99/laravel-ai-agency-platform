<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! (bool) setting('maintenance.enabled', false)) {
            return $next($request);
        }

        if ($request->is('admin*') || $request->is('livewire*') || $request->is('login') || $request->is('logout')) {
            return $next($request);
        }

        $user = $request->user();
        if ($user && $user->hasAnyRole(['super_admin', 'admin'])) {
            return $next($request);
        }

        return response()->view('errors.503', [
            'message' => setting_tr('maintenance.message', null, __('site.maintenance_default')),
        ], 503);
    }
}
