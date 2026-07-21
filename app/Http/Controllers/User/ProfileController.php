<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        return view('user.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'umur' => 'required|integer',
            'jenis_kelamin' => 'required',
            'tinggi_badan' => 'required|numeric',
            'berat_badan' => 'required|numeric',
            'target_berat' => 'required|numeric',
        ]);

        Auth::user()->update([
            'umur' => $request->umur,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tinggi_badan' => $request->tinggi_badan,
            'berat_badan' => $request->berat_badan,
            'target_berat' => $request->target_berat,
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}