<?php

declare(strict_types = 1);

namespace App\Http\Controllers\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\BaseController;
use App\Http\Requests\V1\Collaborator\ImportRequest;
use App\Http\Requests\V1\Collaborator\IndexRequest;
use App\Http\Requests\V1\Collaborator\ShowRequest;
use App\Http\Requests\V1\Collaborator\StoreRequest;
use App\Http\Requests\V1\Collaborator\UpdateRequest;
use App\Services\V1\CollaboratorService;
use App\Http\Resources\CollaboratorResource;
use Illuminate\Database\Eloquent\Collection;

class CollaboratorController extends BaseController
{
    protected string $service  = CollaboratorService::class;
    protected string $resource = CollaboratorResource::class;

    protected array $allowedIncludes = [];

    public function index(IndexRequest $request): JsonResponse | Collection
    {
        $collaborators = $this->getService()->index();

        return response()->json($collaborators);
    }

    public function show(ShowRequest $request, int $id): JsonResponse
    {
        return $this->getService()
            ->show($id, $request->get('includes', []));
    }

    public function store(StoreRequest $request): JsonResponse
    {
        return $this->getService()
            ->store($request->validated());
    }

    public function update(UpdateRequest $request, int $id): JsonResponse
    {
        return $this->getService()
            ->update($id, $request->validated());
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->getService()
            ->destroy($id);
    }

    public function import(ImportRequest $request): JsonResponse
    {
        return $this->getService()
            ->import($request->validated());
    }
}
