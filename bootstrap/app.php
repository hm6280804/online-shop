<?php

use App\Http\Middleware\AgeCheck;
use App\Http\Middleware\logout;
use Illuminate\Container\Attributes\Auth;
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
        // $middleware->append(AgeCheck::class);
         $middleware->alias([
            'logout' => logout::class, // ✅ here
        ]);
        $middleware->redirectGuestsTo(function(){
            return route('account.login');
        });
        

        $middleware->redirectUsersTo(function(){
            return route('account.profile');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
