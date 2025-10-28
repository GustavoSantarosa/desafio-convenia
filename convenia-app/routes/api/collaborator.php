<?php

declare(strict_types = 1);

use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->namespace('V1')
    ->controller('CollaboratorController')
    ->middleware(['auth:jwt'])
    ->group(function (): void {
        Route::post('import', 'import')
            ->name('import');
        Route::apiResource('', 'CollaboratorController')
            ->parameters([
                '' => 'collaborator',
            ]);
    });
