<?php

namespace App\Http\Requests;

use App\Models\Pesanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusPesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Pesanan|null $pesanan */
        $pesanan = $this->route('pesanan');

        return $pesanan !== null
            && auth('tukang')->check()
            && (int) $pesanan->tukang_id === (int) auth('tukang')->id();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    Pesanan::STATUS_DITERIMA,
                    Pesanan::STATUS_DITOLAK,
                    Pesanan::STATUS_SELESAI,
                ]),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in' => 'Status pesanan tidak valid.',
        ];
    }
}
