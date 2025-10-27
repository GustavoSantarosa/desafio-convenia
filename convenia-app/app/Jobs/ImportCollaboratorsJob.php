<?php

declare(strict_types = 1);

namespace App\Jobs;

use App\Models\Collaborator;
use App\Notifications\ImportingFinished;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Response;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ImportCollaboratorsJob implements ShouldQueue
{
    use Batchable;
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private int $chunk;
    private string $cpf_regex;
    private int $cpf_length;
    private bool $ifErrorsSkip = false;

    public function __construct(
        public array $csv
    ) {
        $this->chunk        = config('import.chunk_size_default');
        $this->cpf_regex    = config('import.collaborator.validation_rules.cpf_regex');
        $this->cpf_length   = config('import.collaborator.validation_rules.cpf_length');
        $this->ifErrorsSkip = config('import.collaborator.if_errors_skip', false);
    }

    public function handle(): void
    {
        Log::info(__('Importing template count: ' . count($this->csv)));

        collect($this->csv)->chunk($this->chunk)->each(function ($chunk): void {
            Log::info(__('Processing chunk: ' . json_encode($chunk)));

            $chunk
                ->transform(function (array $item): array {
                    if (isset($item['cpf'])) {
                        $item['cpf'] = preg_replace($this->cpf_regex, '', (string) $item['cpf']);
                    }

                    if (isset($item['cpf']) && mb_strlen($item['cpf']) !== $this->cpf_length) {
                        $message = __('Invalid CPF format for item: ' . json_encode($item));

                        Log::debug($message);
                        $item['errors'][] = $message;

                        abort_unless(
                            $this->ifErrorsSkip,
                            Response::HTTP_UNPROCESSABLE_ENTITY,
                            $message
                        );
                    }
                    if(!isset($item['cpf'])) {
                        $message = __('CPF is missing for item: ' . json_encode($item));

                        Log::debug($message);
                        Log::debug($item);
                        return $item;
                    }

                    if(Collaborator::query()->where('cpf', $item['cpf'])->exists()) {
                        $message = __('Duplicate CPF found for item: ' . json_encode($item));

                        Log::debug($message);
                        $item['errors'][] = $message;

                        abort_unless(
                            $this->ifErrorsSkip,
                            Response::HTTP_UNPROCESSABLE_ENTITY,
                            $message
                        );
                    }

                    return $item;
                })
                ->each(function (array $item): void {
                    if ($item['errors'] ?? false) {
                        Log::debug(__('Skipping item due to errors: ' . json_encode($item)));

                        return;
                    }

                    if(!isset($item['cpf'])) {
                        Log::debug(__('Skipping item due to missing CPF: ' . json_encode($item)));

                        return;
                    }

                    Collaborator::create([
                        'cpf'   => $item['cpf'],
                        'name'  => $item['name'],
                        'email' => $item['email'],
                        'city'  => $item['city'],
                        'state' => $item['state'],
                    ]);

                    Log::info(__('Imported collaborator: ' . json_encode($item)));
                });
        });

        auth()->user()?->notify(new ImportingFinished('Processamento realizado com sucesso.'));
    }

    public function failed(\Throwable $exception): void
    {
        Log::error(__('Importing collaborators job failed: ' . $exception->getMessage()));

        auth()->user()?->notify(new ImportingFinished('Importing collaborators job failed: ' . $exception->getMessage()));
    }
}
