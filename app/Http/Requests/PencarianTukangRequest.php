<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PencarianTukangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['harga_min', 'harga_max'] as $kolom) {
            if ($this->filled($kolom)) {
                $dibersihkan = str_replace('.', '', (string) $this->input($kolom));
                $this->merge([
                    $kolom => $dibersihkan,
                ]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'spesialisasi' => ['nullable', 'string', 'max:100'],
            'kota_kecamatan' => ['nullable', 'string', 'max:150'],
            'harga_min' => ['nullable', 'integer', 'min:0'],
            'harga_max' => ['nullable', 'integer', 'min:0'],
            'rating_min' => ['nullable', 'numeric', 'min:1', 'max:5'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'harga_min.integer' => 'Harga minimal harus berupa angka.',
            'harga_min.min' => 'Harga minimal tidak boleh negatif.',
            'harga_max.integer' => 'Harga maksimal harus berupa angka.',
            'harga_max.min' => 'Harga maksimal tidak boleh negatif.',
            'rating_min.numeric' => 'Rating minimum tidak valid.',
        ];
    }
}
