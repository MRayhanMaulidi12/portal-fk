<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FacultyProfileRequest extends FormRequest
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
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string'],
            'dean_welcome' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'footer' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hero_title.required' => 'Judul hero wajib diisi.',
            'hero_subtitle.required' => 'Subjudul hero wajib diisi.',
            'dean_welcome.required' => 'Sambutan dekan wajib diisi.',
            'vision.required' => 'Visi wajib diisi.',
            'mission.required' => 'Misi wajib diisi.',
            'footer.required' => 'Teks footer wajib diisi.',
        ];
    }
}
