<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePositionRequest extends FormRequest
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
        $rules = [
            'position' => 'required|string|max:255',
            'units' => 'required|integer|exists:units,id',
        ];
    
        if ($this->isMethod('post')) {
            $rules['position'] .= '|unique:positions,name';
        } elseif ($this->isMethod('put') || $this->isMethod('patch')) {
            $positionId = $this->route('position');
            $rules['position'] .= '|unique:positions,name,' . $positionId;
        }
    
        return $rules;
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'position.required' => 'Position name field is required.', 
            'position.unique' => 'This position name already exists.',           
            'units.required' => 'Please select a business unit.'
        ];
    }
}
