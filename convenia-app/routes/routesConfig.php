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
            ->group(base_path('routes/api/collaborator.php'));
    });
