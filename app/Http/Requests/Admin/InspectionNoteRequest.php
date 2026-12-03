<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class InspectionNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('content'))) {
            $this->merge(['content' => trim($this->input('content'))]);
        }
    }

    public function rules(): array
    {
        return ['content' => ['required', 'string', 'max:5000']];
    }

    public function messages(): array
    {
        return [
            'content.required' => 'Catatan pemeriksaan wajib diisi.',
            'content.string' => 'Catatan pemeriksaan harus berupa teks.',
            'content.max' => 'Catatan pemeriksaan maksimal 5.000 karakter.',
        ];
    }
}
