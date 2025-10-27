<?php

declare(strict_types = 1);

namespace App\Services\V1;

use App\Models\Collaborator;
use Illuminate\Support\Collection;

class CollaboratorService // extends BaseService
{
    protected $model = Collaborator::class;

    public function index(): Collection
    {
        return Collaborator::all();
    }

    public function findById(int $id): ?Collaborator
    {
        return Collaborator::find($id);
    }

    public function create(array $data): Collaborator
    {
        return Collaborator::create($data);
    }

    public function update(int $id, array $data): ?Collaborator
    {
        $collaborator = Collaborator::find($id);

        if ($collaborator) {
            $collaborator->update($data);
        }

        return $collaborator;
    }

    public function delete(int $id): bool
    {
        $collaborator = Collaborator::find($id);

        if ($collaborator) {
            return $collaborator->delete();
        }

        return false;
    }

    public function import(array $data): Collection
    {
        $imported = collect();

        foreach ($data as $item) {
            $imported->push(Collaborator::create($item));
        }

        return $imported;
    }
}
