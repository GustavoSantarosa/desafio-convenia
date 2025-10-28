<?php

declare(strict_types = 1);

use Illuminate\Support\Facades\Route;

return fn () => Route::namespace('App\\Http\\Controllers')
    ->middleware([
        'api',
    ])
    ->group(function (): void {
        /*
        |--------------------------------------------------------------------------
        | Routes For Collaborators
        |--------------------------------------------------------------------------
        */
        Route::prefix('collaborators')
            ->name('collaborators.')
            ->middleware(['auth:jwt'])
            ->group(base_path('routes/api/collaborator.php'));
        /*
        |--------------------------------------------------------------------------
        | Routes For Auth
        |--------------------------------------------------------------------------
        */
        Route::prefix('auth')
            ->name('auth.')
            ->group(base_path('routes/api/auth.php'));
    });
