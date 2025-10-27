<?php

declare(strict_types = 1);

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Override;

class CollaboratorResource extends JsonResource
{
    #[Override]
    public function toArray($request)
    {
        return [
            'id'         => (int) $this->id,
            'name'       => (string) $this->name,
            'email'      => (string) $this->email,
            'cpf'        => (string) $this->cpf,
            'city'       => (string) $this->city,
            'state'      => (string) $this->state,
            'created_at' => (string) $this->created_at,
            'updated_at' => (string) $this->updated_at,
        ];
    }
}
