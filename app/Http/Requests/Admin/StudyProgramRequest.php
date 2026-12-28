<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'name.max' => 'Nama program studi maksimal 255 karakter.',
            'degree.required' => 'Jenjang wajib diisi.',
            'degree.max' => 'Jenjang maksimal 100 karakter.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
        ];
    }
}
