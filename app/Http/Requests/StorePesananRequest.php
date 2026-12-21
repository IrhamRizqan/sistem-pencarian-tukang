<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('konsumen')->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'deskripsi' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'deskripsi.required' => 'Deskripsi pekerjaan wajib diisi.',
            'deskripsi.min' => 'Deskripsi pekerjaan minimal 10 karakter.',
            'deskripsi.max' => 'Deskripsi pekerjaan maksimal 1000 karakter.',
        ];
    }
}
