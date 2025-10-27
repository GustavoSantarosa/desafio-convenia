<?php

declare(strict_types = 1);

namespace App\Repository;

use function count;

use Illuminate\Http\Response;

use Illuminate\Support\Collection;

class CsvRepository
{
    protected $csvRaw;
    protected array $csv    = [];
    protected array $header = [];

    public function __construct(protected string $rowLimiter = "\n", protected string $collumLimiter = ';')
    {
    }

    public function getCollection(bool $header = true): Collection
    {
        return new Collection($this->load($header));
    }

    public function getCsv(bool $header = true): array
    {
        return $this->load($header);
    }

    public function getCsvRaw(): string
    {
        return $this->csvRaw;
    }

    public function setRestrictedHeader(array $header): self
    {
        $this->header = $header;

        return $this;
    }

    public function importFile(string $path): self
    {
        $this->csvRaw = str_replace(['﻿'], '', file_get_contents($path));

        return $this;
    }

    private function load(bool $header): array
    {
        $csvRaw = str_getcsv((string) $this->csvRaw, $this->rowLimiter, escape: '\\');

        foreach ($csvRaw as &$row) {
            $this->csv[] = str_getcsv((string) $row, $this->collumLimiter, escape: '\\');
        }

        if ($header) {
            $this->checkHeader();

            foreach ($this->csv as $row) {
                $csvRow = [];

                foreach ($this->header as $index => $collum) {
                    $csvRow += [
                        mb_strtolower((string) $collum) => 'null' != $row[$index] ? $row[$index] : null,
                    ];
                }
                $csvFormated[] = $csvRow;
                unset($csvRow);
            }

            $this->csv = $csvFormated;
        }

        return $this->csv;
    }

    private function checkHeader(): void
    {
        $firstRowHeader = array_shift($this->csv);

        if (0 === count($this->header)) {
            $this->header = $firstRowHeader;

            return;
        }

        abort_if(
            ($result = array_diff($this->header, $firstRowHeader)) !== [],
            Response::HTTP_BAD_REQUEST,
            __('messages.csv.error.invalid_header', ['columns' => implode(', ', $result)])
        );

        abort_if(
            count($this->header) !== count($firstRowHeader),
            Response::HTTP_BAD_REQUEST,
            __('messages.csv.error.less_collum_expected', ['expected' => count($this->header), 'actual' => count($firstRowHeader)])
        );

        $this->header = $firstRowHeader;
    }
}
