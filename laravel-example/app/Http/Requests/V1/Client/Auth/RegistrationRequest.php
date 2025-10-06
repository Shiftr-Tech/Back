<?php

namespace App\Http\Requests\V1\Client\Auth;

use App\Models\User;
use App\Services\General\PhoneNumberService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistrationRequest extends FormRequest
{
    public function __construct(private PhoneNumberService $phoneNumberService)
    {
        parent::__construct();
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $formatted = $this->phoneNumberService->formatToE164(
            (string) $this->input('phone'),
            (string) $this->input('country_code')
        );

        if ($formatted) {
            $this->merge(['phone' => $formatted]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'phone' => ['required',
                function ($attr, $value, $fail) {
                    if (!$this->phoneNumberService->formatToE164($value, $this->input('country_code'))) {
                        return $fail('Only valid US/CA phone numbers are allowed.');
                    }

                    if (User::where('phone', $value)->exists()) {
                        return $fail('The phone number has already been taken.');
                    }
                },
            ],
            'country_code' => ['required', 'string', 'max:5'],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:64',
                'confirmed',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&^()\-_=+{};:,<.>]).+$/'
            ],
            'birthdate' => ['required', 'date', 'before:today'],
            'push_token' => ['nullable', 'string', 'max:512'],
            'device_type' => ['nullable', 'string', 'max:255', 'in:ios,android,unknown'],
        ];
    }
}
