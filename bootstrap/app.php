<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware Spatie: dipakai sebagai 'role:admin' di route
        $middleware->alias([
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);

        // Tamu yang membuka halaman admin diarahkan ke login admin, selain itu ke login biasa
        $middleware->redirectGuestsTo(fn (Request $request) =>
            $request->is('admin', 'admin/*') ? route('admin.login') : route('login')
        );

        // Yang sudah login lalu membuka halaman login diarahkan sesuai role
        $middleware->redirectUsersTo(fn (Request $request) =>
            $request->user()?->hasRole('admin') ? route('admin.dashboard') : route('dashboard')
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();