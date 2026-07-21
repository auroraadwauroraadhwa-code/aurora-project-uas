<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProgramDiet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramUserController extends Controller
{
    /**
     * Menampilkan daftar program diet.
     */
    public function index()
    {
        $program = ProgramDiet::all();

        return view('user.program', compact('program'));
    }

    /**
     * Menyimpan program diet yang dipilih user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'program_diet_id' => 'required|exists:program_diet,id',
        ]);

        $user = Auth::user();

        $user->program_diet_id = $request->program_diet_id;
        $user->save();

        return redirect()->route('user.dashboard')
                         ->with('success', 'Program diet berhasil dipilih.');
    }

    /**
     * Menampilkan program yang dipilih user.
     */
    public function show()
    {
        $user = Auth::user();

        return view('user.program-saya', compact('user'));
    }
}