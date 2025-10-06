<?php

namespace App\Http\Resources\Client\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserAuthResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->clientProfile->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->getRoleNames()[0],
        ];
    }
}
