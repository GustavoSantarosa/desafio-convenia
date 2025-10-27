<?php

declare(strict_types = 1);

namespace App\Services\V1;

use App\Jobs\ImportCollaboratorsJob;
use App\Models\Collaborator;
use App\Repository\CsvRepository;
use App\Services\BaseService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class CollaboratorService extends BaseService
{
    protected string $model = Collaborator::class;

    public function list(Request $request): object
    {
        $result = $this->usePagination($request);

        return (object) [
            'message' => __('Collaborators retrieved successfully.'),
            'data'    => $result,
        ];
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

    public function import(UploadedFile $data): object
    {
        $csv = new CsvRepository(collumLimiter: ',');
        $csv->setRestrictedHeader(config('import.collaborator.headers'));

        $csv->importFile($data->getRealPath());

        if (count($csv->getCollection()) > 0) {
            ImportCollaboratorsJob::dispatch($csv->getCsv(false));
        }

        return (object) [
            'message' => __('Import job dispatched successfully. You will be notified once the import is complete.'),
        ];
    }
}
