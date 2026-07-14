<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerStoreRequest extends FormRequest
{



    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'min:3'],
            'last_name' => ['required', 'min:3'],
            'image' => ['nullable'],
            'Date_of_Birth' => ['nullable'],
            'phone' => ['required', 'min:7'],
            'email' => ['required', 'email'],
            'BAN' => ['required', 'numeric']
        ];
    }
}
