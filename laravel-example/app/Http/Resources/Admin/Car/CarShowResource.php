<?php

namespace App\Http\Resources\Admin\Car;

use App\Services\Google\GoogleCloudStorageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $gcs = app(GoogleCloudStorageService::class);

        $signedFileUrl = $this->file
            ? $gcs->generateSignedUrl($this->file, 60)
            : null;

        return [
            'id' => $this->id,
            'make' => $this->make,
            'model' => $this->model,
            'year_from' => $this->year_from,
            'year_to' => $this->year_to,
            'file' => $signedFileUrl
        ];
    }
}
