<?php

use App\Http\Middleware\AdminAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            'stripe/webhook',
        ]);

        $middleware->alias([
            'admin' => AdminAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

// On cPanel the served document root is the folder *containing* this app, not
// laravel/public. Point public_path() at it so storage:link creates the symlink
// in the right place and Storage::disk('public')->url() resolves. Guarded by the
// index.php check so local development is unaffected.
$documentRoot = dirname(base_path());

if (is_file($documentRoot.'/index.php')) {
    $app->usePublicPath($documentRoot);
}

return $app;
