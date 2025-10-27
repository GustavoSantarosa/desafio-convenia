<?php

declare(strict_types = 1);

namespace App\Http\Controllers;

class BaseController
{
    protected string $service;
    protected string $resource;

    protected function getService()
    {
        return app($this->service);
    }

    protected function getResource()
    {
        return app($this->resource);
    }
}
