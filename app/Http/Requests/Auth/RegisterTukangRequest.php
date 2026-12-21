<?php

namespace App\Http\Requests\Auth;

use App\Support\PilihanTukang;
use Illuminate\Foundation\Http\FormRequest;

class RegisterTukangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $spesialisasi = $this->input('spesialisasi');
        if ($spesialisasi === PilihanTukang::OPSI_LAINNYA) {
            $lainnya = (string) $this->input('spesialisasi_lainnya', '');
            $this->merge([
                'spesialisasi' => $lainnya !== '' ? PilihanTukang::normalisasiTeks($lainnya) : '',
            ]);
        }

        $kota = $this->input('kota_kecamatan');
        if ($kota === PilihanTukang::OPSI_LAINNYA) {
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
        return [
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:tukang,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'nama' => ['required', 'string', 'max:100'],
            'spesialisasi' => ['required', 'string', 'max:100'],
            'pengalaman_tahun' => ['required', 'integer', 'min:0', 'max:70'],
            'harga_min' => ['required', 'integer', 'min:0'],
            'harga_max' => ['required', 'integer', 'gte:harga_min'],
            'alamat' => ['required', 'string', 'max:500'],
            'kota_kecamatan' => ['required', 'string', 'max:150'],
            'kontak' => ['required', 'string', 'max:20', 'unique:tukang,kontak'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'nama.required' => 'Nama lengkap wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'pengalaman_tahun.required' => 'Pengalaman (tahun) wajib diisi.',
            'pengalaman_tahun.integer' => 'Pengalaman harus berupa angka bulat.',
            'pengalaman_tahun.min' => 'Pengalaman minimal 0 tahun.',
            'harga_min.required' => 'Harga minimal wajib diisi.',
            'harga_min.integer' => 'Harga minimal harus berupa angka bulat.',
            'harga_min.min' => 'Harga minimal tidak boleh negatif.',
            'harga_max.required' => 'Harga maksimal wajib diisi.',
            'harga_max.integer' => 'Harga maksimal harus berupa angka bulat.',
            'harga_max.gte' => 'Harga maksimal harus lebih besar atau sama dengan harga minimal.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'kota_kecamatan.required' => 'Kota/Kecamatan wajib diisi.',
            'kontak.required' => 'Nomor HP wajib diisi.',
            'kontak.max' => 'Nomor HP maksimal 20 karakter.',
            'kontak.unique' => 'Nomor HP sudah terdaftar.',
        ];
    }
}
