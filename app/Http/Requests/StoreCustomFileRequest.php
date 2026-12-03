<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomFileRequest extends FormRequest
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
            'excel_file' => [
                'nullable',
                'file',
                'mimes:xlsx,xls',
                'max:5120',
            ],

            // Required when importing an Excel file
            'import_date' => 'required_with:excel_file|date',

            // Manual entry fields
            'name' => 'nullable|string',
            'be_number' => 'required_without:excel_file|string|nullable',
            'type' => 'required_without:excel_file|in:IM,EX|nullable',
            'date' => 'required_without:excel_file|date_format:d/m/Y|nullable',

            'agentain' => 'nullable|string',
            'year' => 'nullable|string',
        ];
    }


    /**
     * Get the validation messages that apply to the request.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'excel_file.required' => 'Please select an Excel file to upload.',
            'excel_file.file' => 'The uploaded file is not valid.',
            'excel_file.mimes' => 'The file must be an Excel file (xlsx or xls).',
            'excel_file.max' => 'The file size must not be greater than 5MB.',
        ];
    }
}
