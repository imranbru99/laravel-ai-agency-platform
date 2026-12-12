<?php

namespace App\Http\Middleware;

use App\Models\RedirectRule;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') || $request->is('admin*') || $request->is('livewire*')) {
            return $next($request);
        }

        try {
            if (! Schema::hasTable('redirects')) {
                return $next($request);
            }

            $path = '/'.ltrim($request->path(), '/');
            $rule = RedirectRule::query()
                ->where('from_path', $path)
                ->where('is_active', true)
                ->first();

            if ($rule) {
                $rule->increment('hits');

                return redirect()->to($rule->to_url, $rule->status_code);
            }
        } catch (Throwable) {
            // Safe fallback
        }

        return $next($request);
    }
}
