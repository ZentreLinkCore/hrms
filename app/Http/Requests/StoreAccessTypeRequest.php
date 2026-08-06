<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAccessTypeRequest extends FormRequest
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
        $accessTypeId = $this->route('id');

        return [
            'type' => ['required', 'string', 'max:100', Rule::unique('accesstype', 'type')->ignore($accessTypeId)],
            'employees_portal_access' => 'required|boolean',
            'manager_portal_access' => 'required|boolean',
            'hr_portal_access' => 'required|boolean',
            'tk_portal_access' => 'required|boolean',
            'payroll_portal_access' => 'required|boolean',
            'adm_portal_access' => 'required|boolean',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Role name is required.',
            'type.unique' => 'A role with this name already exists.',
        ];
    }
}
