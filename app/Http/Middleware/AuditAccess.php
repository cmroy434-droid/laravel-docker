<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use App\Models\Setting;
use Closure;

class AuditAccess
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        $settings = Setting::query()->first();
        if ($settings?->audit_mode) {
            AuditLog::create([
                'user_id' => optional($request->user())->id,
                'action' => 'access',
                'entity_type' => null,
                'entity_id' => null,
                'route' => $request->path(),
                'method' => $request->method(),
                'meta' => ['ip' => $request->ip(), 'query' => $request->query()],
            ]);
        }
        return $response;
    }
}
