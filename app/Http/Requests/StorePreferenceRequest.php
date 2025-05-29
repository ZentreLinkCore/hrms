<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePreferenceRequest extends FormRequest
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
            'code' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'remarks' => 'nullable|string',
            'measure' => 'required|integer|exists:prefmeasure,id',
            'value' => 'required|string|max:255',
        ];

        if ($this->isMethod('post')) {
            $rules['code'] .= '|unique:preferences,alias';
            $rules['description'] .= '|unique:preferences,prefname';
        } elseif ($this->isMethod('put') || $this->isMethod('patch')) {
            $preferenceId = $this->route('preference');
            $rules['code'] .= '|unique:preferences,alias,' . $preferenceId . ',id';
            $rules['description'] .= '|unique:preferences,prefname,' . $preferenceId . ',id';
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
            'code.required' => 'Code field is required.', 
            'description.required' => 'Description field is required.', 
            'remarks.string' => 'Remarks must be a text value.', 
            'measure.required' => 'Measure field is required.', 
            'value.required' => 'Value field is required.', 
        ];
    }
}
