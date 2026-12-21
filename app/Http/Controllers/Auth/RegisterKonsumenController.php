<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterKonsumenRequest;
use App\Models\Konsumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterKonsumenController extends Controller
{
    public function create(): View
    {
        return view('auth.register-konsumen');
    }

    public function store(RegisterKonsumenRequest $request): RedirectResponse
    {
        $konsumen = Konsumen::create($request->validated());

        Auth::guard('konsumen')->login($konsumen);
        $request->session()->regenerate();

        return redirect()->route('beranda')->with('sukses', 'Pendaftaran konsumen berhasil.');
    }
}
