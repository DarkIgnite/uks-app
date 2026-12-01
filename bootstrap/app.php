<?php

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
        $middleware->trustProxies(at: '*'); // percaya proxy hosting supaya link dan form tetap https
        $middleware->alias([ // beri nama pendek untuk middleware
            'admin' => \App\Http\Middleware\AdminMiddleware::class, // dipakai di route khusus admin
        ]); // akhir alias
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
