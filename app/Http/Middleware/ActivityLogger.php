<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActivityLogger
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (!auth()->check()) return;
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) return;

        $method = $request->method();
        $path = $request->path();

        $action = match(true) {
            str_contains($path, 'login') => 'login',
            $method === 'POST' => 'create',
            in_array($method, ['PUT', 'PATCH']) => 'update',
            $method === 'DELETE' => 'delete',
            default => 'action',
        };

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => "[$method] /{$path}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
