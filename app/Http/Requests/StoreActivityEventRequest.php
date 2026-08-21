<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityEventRequest extends FormRequest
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
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'title'       => "{$required}|string|max:255",
            'description' => 'nullable|string',
            'start_date'  => "{$required}|date",
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'location'    => 'nullable|string|max:255',
            'organizer'   => 'nullable|string|max:255',
            'time_start'  => 'nullable|string',
            'file'        => 'nullable|file|mimes:pdf,docx,xlsx,csv,xls,jpg,jpeg,png|max:2048',
        ];
    }
}
