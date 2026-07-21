<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProgressDiet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgressDietController extends Controller
{
    public function index()
    {
        $progress = ProgressDiet::where('user_id', Auth::id())
            ->latest()
            ->paginate(5);

        return view('user.progress_diet.index', compact('progress'));
    }

    public function create()
    {
        return view('user.progress_diet.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'berat_badan' => 'required|numeric',
            'catatan' => 'nullable',
        ]);

        $user = Auth::user();

        // Cek apakah tinggi badan sudah diisi
        if (!$user->tinggi_badan || $user->tinggi_badan <= 0) {
            return redirect()
                ->route('profile.edit')
                ->with('error', 'Silakan lengkapi tinggi badan pada profil terlebih dahulu.');
        }

        $tinggi = $user->tinggi_badan / 100;
        $bmi = round($request->berat_badan / ($tinggi * $tinggi), 2);

        ProgressDiet::create([
            'user_id' => $user->id,
            'tanggal' => $request->tanggal,
            'berat_badan' => $request->berat_badan,
            'bmi' => $bmi,
            'catatan' => $request->catatan,
        ]);

        return redirect()
            ->route('progress-diet.index')
            ->with('success', 'Progress berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $progress = ProgressDiet::findOrFail($id);

        return view('user.progress_diet.edit', compact('progress'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'berat_badan' => 'required|numeric',
            'catatan' => 'nullable',
        ]);

        $progress = ProgressDiet::findOrFail($id);

        $user = Auth::user();

        if (!$user->tinggi_badan || $user->tinggi_badan <= 0) {
            return redirect()
                ->route('profile.edit')
                ->with('error', 'Silakan lengkapi tinggi badan pada profil terlebih dahulu.');
        }

        $tinggi = $user->tinggi_badan / 100;
        $bmi = round($request->berat_badan / ($tinggi * $tinggi), 2);

        $progress->update([
            'tanggal' => $request->tanggal,
            'berat_badan' => $request->berat_badan,
            'bmi' => $bmi,
            'catatan' => $request->catatan,
        ]);

        return redirect()
            ->route('progress-diet.index')
            ->with('success', 'Progress berhasil diubah.');
    }

    public function destroy($id)
    {
        $progress = ProgressDiet::findOrFail($id);

        $progress->delete();

        return redirect()
            ->route('progress-diet.index')
            ->with('success', 'Progress berhasil dihapus.');
    }
}