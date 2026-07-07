<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramDiet;
use App\Models\MenuMakanan;
use Illuminate\Http\Request;

class ProgramDietController extends Controller
{
    public function index()
    {
        $program = ProgramDiet::with('menuMakanan')
                    ->latest()
                    ->paginate(5);

        return view('admin.program_diet.index', compact('program'));
    }

    public function create()
    {
        $menu = MenuMakanan::all();

        return view('admin.program_diet.create', compact('menu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_program' => 'required|max:100',
            'deskripsi' => 'nullable',
            'menu_makanan' => 'nullable|array'
        ]);

        $program = ProgramDiet::create([
            'nama_program' => $request->nama_program,
            'deskripsi' => $request->deskripsi,
        ]);

        if ($request->menu_makanan) {
            $program->menuMakanan()->sync($request->menu_makanan);
        }

        return redirect()->route('program-diet.index')
            ->with('success', 'Program diet berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $program = ProgramDiet::with('menuMakanan')->findOrFail($id);

        $menu = MenuMakanan::all();

        return view('admin.program_diet.edit', compact('program', 'menu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_program' => 'required|max:100',
            'deskripsi' => 'nullable',
            'menu_makanan' => 'nullable|array'
        ]);

        $program = ProgramDiet::findOrFail($id);

        $program->update([
            'nama_program' => $request->nama_program,
            'deskripsi' => $request->deskripsi,
        ]);

        $program->menuMakanan()->sync($request->menu_makanan ?? []);

        return redirect()->route('program-diet.index')
            ->with('success', 'Program diet berhasil diubah.');
    }

    public function destroy($id)
    {
        $program = ProgramDiet::findOrFail($id);

        $program->menuMakanan()->detach();

        $program->delete();

        return redirect()->route('program-diet.index')
            ->with('success', 'Program diet berhasil dihapus.');
    }
}