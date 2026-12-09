
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\LogPageView;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Trust Render's reverse proxy to detect HTTPS correctly
        $middleware->trustProxies(at: '*');

        // Existing page view logging middleware
        $middleware->append(LogPageView::class);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
