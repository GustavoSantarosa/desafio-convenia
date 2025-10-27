<?php

declare(strict_types = 1);

namespace App\Services;

use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;

class BaseService
{
    protected string $model;
    protected Builder $query;

    protected function getModel()
    {
        return new $this->model();
    }

    protected function getQuery(): Builder
    {
        if (!isset($this->query)) {
            $this->query = $this->getModel()::query();
        }

        return $this->query;
    }

    protected function usePagination(Request $request): LengthAwarePaginator
    {
        $perPage = $request->validated('per_page', 15);
        $page    = $request->validated('page', 1);

        return $this->getQuery()->paginate($perPage, ['*'], 'page', $page);
    }
}
