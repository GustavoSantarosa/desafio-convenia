<?php

declare(strict_types = 1);

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BaseController
{
    use AuthorizesRequests;

    protected string $service;
    protected string $resource;

    protected function getService(): object
    {
        return app($this->service);
    }

    protected function getResource(): string
    {
        return $this->resource;
    }

    protected function response(string $resource, object | array $result, int $status = 200): JsonResponse
    {
        if (is_array($result)) {
            $result = (object) $result;
        }

        $content = [
            'message' => $result->message ?? 'Operation successful',
            'data'    => null,
        ];

        if ($result->data instanceof LengthAwarePaginator) {
            $content['pagination'] = [
                'total'          => $result->data->total(),
                'current_page'   => $result->data->currentPage(),
                'next_page'      => $result->data->hasMorePages() ? $result->data->currentPage() + 1 : null,
                'last_page'      => $result->data->lastPage(),
                'per_page'       => $result->data->perPage(),
                'has_more_pages' => $result->data->hasMorePages(),
            ];
        }

        $resource = $result?->data instanceof LengthAwarePaginator || $result?->data instanceof Collection
            ? ($resource::collection($result?->data))->items()
            : new $resource($result);

        $content['data'] = $resource;

        return response()->json($content, $status);
    }
}
