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
    public function rules(): array {
        $rules = [
            'remarks' => 'nullable|string|max:500',
        ];

         if ($this->has('remove') && $this->boolean('remove')) {
            $rules['remove'] = 'required|boolean';
            return $rules;
        }

        if ($this->hasFile('pic')) {
            $rules['pic'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        } else {
            $rules['changes'] = [
                'required',
                function ($attribute, $value, $fail) {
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
            ];
            $rules['changes.*.change_request'] = 'required|string|max:255';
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
            'changes.required' => 'At least one change is required.',
            'remarks.max' => 'Remarks must not exceed 500 characters.',
            'pic.mimes' => 'Image should be jpeg, png, jpg, gif, webp.'
        ];
    }
}
