<?php

declare(strict_types = 1);

use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->namespace('V1')
    ->controller('CollaboratorController')
    ->group(function (): void {
        Route::apiResource('', 'CollaboratorController')
            ->parameters([
                '' => 'id',
            ]);
    });
