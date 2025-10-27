<?php

declare(strict_types = 1);

namespace App\Services\V1;

use App\Models\Collaborator;
use App\Services\BaseService;
use Illuminate\Support\Collection;

class CollaboratorService extends BaseService
{
    protected string $model = Collaborator::class;

    public function index(): Collection
    {
        return $this->getModel()::all();
    }

    public function findById(int $id): ?Collaborator
    {
        return $this->getModel()::find($id);
    }

    public function create(array $data): Collaborator
    {
        return $this->getModel()::create($data);
    }

    public function update(int $id, array $data): ?Collaborator
    {
        $collaborator = $this->getModel()::find($id);

        if ($collaborator) {
            $collaborator->update($data);

            return $collaborator;
        }

        return null;
    }

    public function delete(int $id): bool
    {
        $collaborator = $this->getModel()::find($id);

        if ($collaborator) {
            return $collaborator->delete();
        }

        return false;
    }

    public function import(array $data): Collection
    {
        $imported = collect();

        foreach ($data as $item) {
            $imported->push($this->getModel()::create($item));
        }

        return $imported;
    }
}
