<?php

use App\Http\Middleware\SetLocale;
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
        $middleware->web(append: [
            SetLocale::class,
        ]);

        /*
         * Livewire POST /livewire/update peut être bloqué par ModSecurity o2switch.
         * Exception CSRF conservée pour les autres pages Livewire éventuelles.
         * La landing Ads (/) n'utilise plus Livewire — voir routes/web.php.
         */
        $middleware->validateCsrfTokens(except: [
            'livewire/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
