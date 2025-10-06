<?php

namespace App\Http\Resources\Admin\User;

use App\Services\Google\GoogleCloudStorageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use libphonenumber\PhoneNumberUtil;

class ProfileInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if ($this->phone) {
            $phoneUtil = PhoneNumberUtil::getInstance();
            $numberProto = $phoneUtil->parse($this->phone, null);
        } else {
            $numberProto = null;
        }

        $gcs = app(GoogleCloudStorageService::class);

        $signedFileUrl = $this->adminProfile->avatar
            ? $gcs->generateSignedUrl($this->adminProfile->avatar, 60)
            : null;

        return [
            'id' => $this->id,
            'name' => $this->adminProfile->name,
            'email' => $this->email,
            'phone' => (string) $numberProto?->getNationalNumber(),
            'country_code' => (string) $numberProto?->getCountryCode(),
            'avatar' => $signedFileUrl
        ];
    }
}
