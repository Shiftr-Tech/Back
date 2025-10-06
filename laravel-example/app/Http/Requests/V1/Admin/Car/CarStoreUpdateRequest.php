<?php

namespace App\Http\Requests\V1\Admin\Car;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CarStoreUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'model' => ['required', 'string', 'max:255'],
            'make' => ['required', 'string', 'max:255'],
            'year_from' => ['required', 'integer', 'min:1886', 'max:' . date('Y')],
            'year_to' => ['required', 'integer', 'min:1886', 'max:' . date('Y')],
            'file' => [Rule::requiredIf($this->isMethod('post')), 'file', 'mimes:glb', 'max:30720'],
        ];
    }
}
