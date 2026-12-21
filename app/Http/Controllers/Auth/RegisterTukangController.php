<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterTukangRequest;
use App\Models\Tukang;
use App\Support\PilihanTukang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterTukangController extends Controller
{
    public function create(): View
    {
        return view('auth.register-tukang', [
            'daftarSpesialisasi' => PilihanTukang::spesialisasi(),
            'daftarKotaKecamatan' => PilihanTukang::kotaKecamatan(),
        ]);
    }

    public function store(RegisterTukangRequest $request): RedirectResponse
    {
        $tukang = Tukang::create($request->validated());

        Auth::guard('tukang')->login($tukang);
        $request->session()->regenerate();

        return redirect()->route('tukang.dashboard')->with('sukses', 'Pendaftaran tukang berhasil.');
    }
}
