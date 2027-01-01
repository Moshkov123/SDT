<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class UserResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */

    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'surname'    => $this->surname,
            'name'       => $this->name,
            'patronymic' => $this->patronymic,
            'email'      => $this->email,
            'role'       => $this->role?->name,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}

