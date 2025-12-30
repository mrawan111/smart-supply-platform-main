<?php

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
    ->withMiddleware(function (Middleware $middleware): void {
         //
          $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'role_organization' => \App\Http\Middleware\RoleOrganization::class,
            'lang' => \App\Http\Middleware\SetLocale::class,
            'visitor' => \App\Http\Middleware\LogVisitor::class, // ✅ أضف هذا
            'checkUserStatus' => \App\Http\Middleware\CheckUserStatus::class, // ✅ هنا


        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
