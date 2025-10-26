<?php

declare(strict_types = 1);

namespace App\Http\Middleware;

use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\SubstituteBindings;
use QuantumTecnology\ControllerBasicsExtension\Middleware\CheckRouteLevelMiddleware;
use QuantumTecnology\ControllerBasicsExtension\Middleware\CryptographyMiddleware;

class AppMiddleware
{
    public function __invoke(Middleware $middleware): void
    {
        $middleware
            ->priority([])
            ->use([])
            ->alias([])
            ->prepend([
                // Outros middlewares que precisam ser executados antes
                // CryptographyMiddleware::class,
            ])->append([
                // Outros middlewares que precisam ser executados depois
            ])->api([]);
    }
}
