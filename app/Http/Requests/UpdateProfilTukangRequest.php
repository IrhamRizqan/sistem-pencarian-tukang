<?php

namespace App\Http\Requests;

use App\Support\PilihanTukang;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfilTukangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('tukang')->check();
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('spesialisasi') === PilihanTukang::OPSI_LAINNYA) {
            $lainnya = (string) $this->input('spesialisasi_lainnya', '');
            $this->merge([
                'spesialisasi' => $lainnya !== '' ? PilihanTukang::normalisasiTeks($lainnya) : '',
            ]);
        }

        if ($this->input('kota_kecamatan') === PilihanTukang::OPSI_LAINNYA) {
            $lainnya = (string) $this->input('kota_kecamatan_lainnya', '');
            $this->merge([
                'kota_kecamatan' => $lainnya !== '' ? PilihanTukang::normalisasiTeks($lainnya) : '',
            ]);
        }

        foreach (['harga_min', 'harga_max'] as $kolomHarga) {
            if ($this->filled($kolomHarga)) {
                $this->merge([
                    $kolomHarga => str_replace('.', '', (string) $this->input($kolomHarga)),
                ]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $tukangId = auth('tukang')->id();

        return [
            'nama' => ['required', 'string', 'max:100'],
            'spesialisasi' => ['required', 'string', 'max:100'],
            'pengalaman_tahun' => ['required', 'integer', 'min:0', 'max:70'],
            'harga_min' => ['required', 'integer', 'min:0'],
            'harga_max' => ['required', 'integer', 'gte:harga_min'],
            'alamat' => ['required', 'string', 'max:500'],
            'kota_kecamatan' => ['required', 'string', 'max:150'],
            'kontak' => ['required', 'string', 'max:20', Rule::unique('tukang', 'kontak')->ignore($tukangId)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'pengalaman_tahun.required' => 'Pengalaman (tahun) wajib diisi.',
            'pengalaman_tahun.integer' => 'Pengalaman harus berupa angka bulat.',
            'pengalaman_tahun.min' => 'Pengalaman minimal 0 tahun.',
            'harga_min.required' => 'Tarif minimal wajib diisi.',
            'harga_min.integer' => 'Tarif minimal harus berupa angka bulat.',
            'harga_min.min' => 'Tarif minimal tidak boleh negatif.',
            'harga_max.required' => 'Tarif maksimal wajib diisi.',
            'harga_max.integer' => 'Tarif maksimal harus berupa angka bulat.',
            'harga_max.gte' => 'Tarif maksimal harus lebih besar atau sama dengan tarif minimal.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'kota_kecamatan.required' => 'Kota/Kecamatan wajib diisi.',
            'kontak.required' => 'Nomor HP wajib diisi.',
            'kontak.max' => 'Nomor HP maksimal 20 karakter.',
            'kontak.unique' => 'Nomor HP sudah digunakan tukang lain.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ];
    }
}
