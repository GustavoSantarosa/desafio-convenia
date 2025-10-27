<?php

namespace App\Http\Controllers\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\BaseController;
use App\Services\V1\CollaboratorService;
use App\Http\Resources\CollaboratorResource;

class CollaboratorController extends BaseController
{
    protected string $service  = CollaboratorService::class;
    protected string $resource = CollaboratorResource::class;

    protected array $allowedIncludes = [];

    public function index(): JsonResponse
    {
        return $this->getService()
            ->index();
    }

    public function show(Request $request, int $id): JsonResponse
    {
        return $this->getService()
            ->show($id, $request->get('includes', []));
    }

    public function store(Request $request): JsonResponse
    {
        return $this->getService()
            ->store($request->all());
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return $this->getService()
            ->update($id, $request->all());
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->getService()
            ->destroy($id);
    }

    public function import(Request $request): JsonResponse
    {
        return $this->getService()
            ->import($request->all());
    }
}
