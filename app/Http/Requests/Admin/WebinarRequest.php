<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class WebinarRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'speaker' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'starts_at' => ['required', 'date'],
            'registration_deadline' => ['required', 'date', 'before_or_equal:starts_at'],
            'quota' => ['required', 'integer', 'min:1', 'max:100000'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul webinar wajib diisi.',
            'title.max' => 'Judul webinar maksimal 255 karakter.',
            'speaker.required' => 'Nama pembicara wajib diisi.',
            'speaker.max' => 'Nama pembicara maksimal 255 karakter.',
            'description.required' => 'Deskripsi webinar wajib diisi.',
            'starts_at.required' => 'Waktu mulai webinar wajib diisi.',
            'starts_at.date' => 'Waktu mulai webinar tidak valid.',
            'registration_deadline.required' => 'Batas pendaftaran wajib diisi.',
            'registration_deadline.date' => 'Batas pendaftaran tidak valid.',
            'registration_deadline.before_or_equal' => 'Batas pendaftaran tidak boleh setelah waktu mulai webinar.',
            'quota.required' => 'Kuota peserta wajib diisi.',
            'quota.integer' => 'Kuota peserta harus berupa angka bulat.',
            'quota.min' => 'Kuota peserta minimal 1 orang.',
            'poster.image' => 'Poster harus berupa file gambar.',
            'poster.mimes' => 'Poster harus berformat JPG atau PNG.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ];
    }
}
