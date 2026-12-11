<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

class ApplyJobRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'resume_option' => 'required|string',
            'resume_file' => 'required_if:resume_option,new_resume|file|mimes:pdf|max:5120',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $file = $this->file('resume_file');

            if ($file !== null && ! $file->isValid()) {
                Log::warning('Resume upload failed before validation.', [
                    'error_code' => $file->getError(),
                    'error_message' => $file->getErrorMessage(),
                ]);
            }
        });
    }

    public function messages(): array
    {
        return [
            'resume_option.required' => 'Please select a resume or upload a new one',
            'resume_file.required' => 'The resume file is required',
            'resume_file.file' => 'The resume must be a file',
        ];
    }
}
