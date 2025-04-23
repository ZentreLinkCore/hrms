<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'unittype' => 'required|integer|exists:unittype,id',
            'idunder' => 'required|integer|exists:units,id',
            'site' => 'required|integer|exists:site,id',
            'status' => 'required|integer|in:0,1',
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
            'name.required' => 'Classification name field is required.',            
            'unittype.required' => 'Please select a unit type.',
            'idunder.required' => 'Classification under field is required.',
            'site.required' => 'Please select a site.',
            'status.required' => 'Please select a status.',
        ];
    }
}
