<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChangeRequest extends FormRequest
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
            'changes' => [
                'required',
                function ($attribute, $value, $fail) {
                    // Accept JSON string or array
                    $data = is_array($value) ? $value : json_decode($value, true);
                    if (!is_array($data) || count($data) < 1) {
                        $fail('The changes field must be a non-empty array.');
                        return;
                    }
                    foreach ($data as $item) {
                        if (
                            !is_array($item) ||
                            !isset($item['field']) || !is_string($item['field']) || empty($item['field']) ||
                            !isset($item['change_request']) || !is_string($item['change_request']) || strlen($item['change_request']) > 255
                        ) {
                            $fail('Each change must have a "field" (string) and a "change_request" (string, max 255 chars).');
                            return;
                        }
                    }
                }
            ],
            'changes.*.change_request' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:500',
            'file' => 'nullable|file|mimes:pdf,docx,xlsx,csv,xls,jpg,jpeg,png|max:2048',
        ];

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
            'changes.required' => 'At least one change is required.',
            'remarks.max' => 'Remarks must not exceed 500 characters.',
            'file.mimes' => 'The file must be a file of type: pdf, docx, xlsx, csv, xls, jpg, jpeg, png.',
            'file.max' => 'The file may not be greater than 2MB.',
            'approvers.required' => 'Approvers field is required.',
            'date_approve.required' => 'Date approve field is required.',
            'date_approve.date' => 'Date approve must be a valid date.',
        ];
    }
}
