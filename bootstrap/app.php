<?php

use App\Http\Middleware\CekRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Alias middleware role: ->middleware('role:admin')
        $middleware->redirectGuestsTo('/index?login=1');
        $middleware->alias([
            'role' => CekRole::class,
        ]);

        // Pengunjung belum login yang membuka halaman terlindungi -> buka modal login di /index
        $middleware->redirectGuestsTo('/index?login=1');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
