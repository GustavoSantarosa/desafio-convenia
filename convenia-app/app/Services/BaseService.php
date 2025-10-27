<?php

declare(strict_types = 1);

namespace App\Services;

class BaseService
{
    protected string $model;

    protected function getModel()
    {
        return new $this->model();
    }
}
