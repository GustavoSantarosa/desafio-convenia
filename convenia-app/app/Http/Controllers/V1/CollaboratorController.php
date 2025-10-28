<?php

declare(strict_types = 1);

namespace App\Http\Controllers\V1;

use App\Http\Controllers\BaseController;
use App\Http\Requests\V1\Collaborator\ImportRequest;
use App\Http\Requests\V1\Collaborator\IndexRequest;
use App\Http\Requests\V1\Collaborator\StoreRequest;
use App\Http\Requests\V1\Collaborator\UpdateRequest;
use App\Http\Resources\CollaboratorResource;
use App\Models\Collaborator;
use App\Services\V1\CollaboratorService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @method CollaboratorService getService()
 */
class CollaboratorController extends BaseController
{
    protected string $service  = CollaboratorService::class;
    protected string $resource = CollaboratorResource::class;

    public function index(IndexRequest $request): JsonResponse | Collection
    {
        $collaborators = $this->getService()->list($request);

        return $this->response($this->getResource(), $collaborators);
    }

    public function show(int $id): JsonResponse
    {
        $collaborator = $this->getService()
            ->findById($id);

        return $this->response($this->getResource(), $collaborator);
    }

    public function store(StoreRequest $request): JsonResponse
    {
        $collaborator = $this->getService()
            ->create($request->validated());

        return $this->response($this->getResource(), $collaborator);
    }

    public function update(UpdateRequest $request, int $collaborator): JsonResponse
    {
        $this->authorize('update', $collaborator);

        $collaborator = $this->getService()
            ->update($collaborator, $request->validated());

        return $this->response($this->getResource(), $collaborator);
    }

    public function destroy(Collaborator $collaborator): JsonResponse
    {
        $this->authorize('delete', $collaborator);

        $result = $this->getService()
            ->delete($collaborator->id);

        return response()->json([
            'message' => $result->message,
        ]);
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
