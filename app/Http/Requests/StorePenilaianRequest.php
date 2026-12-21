<?php

namespace App\Http\Requests;

use App\Models\Pesanan;
use Illuminate\Foundation\Http\FormRequest;

class StorePenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Pesanan|null $pesanan */
        $pesanan = $this->route('pesanan');

        return $pesanan !== null
            && auth('konsumen')->check()
            && (int) $pesanan->konsumen_id === (int) auth('konsumen')->id();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'skor_bintang' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'skor_bintang.required' => 'Pilih rating bintang antara 1 sampai 5.',
            'skor_bintang.integer' => 'Rating bintang harus berupa angka bulat.',
            'skor_bintang.min' => 'Rating minimal 1 bintang.',
            'skor_bintang.max' => 'Rating maksimal 5 bintang.',
            'komentar.max' => 'Komentar maksimal 1000 karakter.',
        ];
    }
}
