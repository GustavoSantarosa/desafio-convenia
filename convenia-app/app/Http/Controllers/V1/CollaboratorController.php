<?php

declare(strict_types = 1);

namespace App\Http\Controllers\V1;

use App\Http\Controllers\BaseController;
use App\Http\Requests\V1\Collaborator\ImportRequest;
use App\Http\Requests\V1\Collaborator\IndexRequest;
use App\Http\Requests\V1\Collaborator\ShowRequest;
use App\Http\Requests\V1\Collaborator\StoreRequest;
use App\Http\Requests\V1\Collaborator\UpdateRequest;
use App\Http\Resources\CollaboratorResource;
use App\Services\V1\CollaboratorService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CollaboratorController extends BaseController
{
    protected string $service  = CollaboratorService::class;
    protected string $resource = CollaboratorResource::class;

    protected array $allowedIncludes = [];

    public function index(IndexRequest $request): JsonResponse | Collection
    {
        $collaborators = $this->getService()->list($request);

        return $this->response($this->getResource(), $collaborators);
    }

    public function show(Request $request, int $id): JsonResponse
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
        $result = $this->getService()
            ->import(collect($request->validated())->first());

        return response()->json([
            'message' => $result->message,
        ]);
    }
}
