<?php

declare(strict_types = 1);

use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->namespace('V1')
    ->controller('AuthController')
    ->group(function (): void {
        Route::post('login', 'AuthController@login');
        Route::post('logout', 'AuthController@logout');
        Route::post('refresh', 'AuthController@refresh');
        Route::post('me', 'AuthController@me');
    });
