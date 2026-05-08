<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:256'],
            'edrpou' => ['required', 'string', 'max:10'],
            'address' => ['required', 'string'],
        ];
    }

    public function messages() : array
    {
        return [
            'name.required' => 'Name is required',
            'name.max' => 'Name cannot be more than 255 characters',
            'edrpou.required' => 'EDRPOU is required',
            'edrpou.max' => 'EDRPOU cannot be more than 10 characters',
            'address.required' => 'Address is required',
        ];
    }
}
