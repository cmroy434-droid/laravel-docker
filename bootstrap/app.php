<?php

use App\Http\Middleware\AuditAccess;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Don't trust any proxies in local development to avoid IP validation issues
        // $middleware->trustProxies(at: ['127.0.0.1', '::1']);
        $middleware->statefulApi();
        
        // Register custom middleware aliases
        $middleware->alias([
            'audit' => AuditAccess::class,
        ]);
        
        // Exclude specific routes from CSRF verification if needed
        $middleware->validateCsrfTokens(except: [
            '/',
            'login',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
