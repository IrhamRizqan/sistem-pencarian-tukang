<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfilTukangRequest;
use App\Support\PilihanTukang;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfilTukangController extends Controller
{
    public function edit(): View
    {
        return view('tukang.profil', [
            'tukang' => auth('tukang')->user(),
            'daftarSpesialisasi' => PilihanTukang::spesialisasi(),
            'daftarKotaKecamatan' => PilihanTukang::kotaKecamatan(),
        ]);
    }

    public function update(UpdateProfilTukangRequest $request): RedirectResponse
    {
        $tukang = auth('tukang')->user();
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $tukang->update($data);

        return redirect()
            ->route('tukang.dashboard')
            ->with('sukses', 'Profil tukang berhasil diperbarui.');
    }
}
