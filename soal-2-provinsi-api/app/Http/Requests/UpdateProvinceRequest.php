<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProvinceRequest extends FormRequest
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
        // Ignore the current province id when checking for code uniqueness
        $provinceId = $this->route('id'); // Assuming the route parameter is named 'id' or we can get it from the model binding if used.
        // However, the controller used $id manual binding. If we switch to model binding later it might be 'province'.
        // For now let's assume raw ID is passed.

        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:provinces,code,' . $provinceId,
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'code.required' => 'Code is required.',
            'code.unique' => 'Code must be unique.',
        ];
    }
}
