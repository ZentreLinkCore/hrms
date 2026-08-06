<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserAccountRequest extends FormRequest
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
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'mname' => 'nullable|string|max:255',
            'email' => 'required|email|unique:accounts,email',
            'access_type_id' => 'required|integer|exists:accesstype,id|not_in:1',
            'generate_password' => 'sometimes|boolean',
            'password' => 'required_if:generate_password,false|nullable|string|min:8',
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
            'fname.required' => 'First name is required.',
            'lname.required' => 'Last name is required.',
            'email.required' => 'Email is required.',
            'email.unique' => 'This email is already in use by another account.',
            'access_type_id.required' => 'Please select a role.',
            'access_type_id.exists' => 'The selected role does not exist.',
            'access_type_id.not_in' => 'The Sysadmin role cannot be assigned.',
            'password.required_if' => 'A password is required unless you choose to generate one.',
        ];
    }
}
