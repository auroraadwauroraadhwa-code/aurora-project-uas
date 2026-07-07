<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuMakanan;
use App\Models\KategoriMakanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuMakananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menu = MenuMakanan::with('kategori')
                ->latest()
                ->paginate(5);

        return view('admin.menu_makanan.index', compact('menu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = KategoriMakanan::all();

        return view('admin.menu_makanan.create', compact('kategori'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_menu' => 'required|max:100',
            'kalori' => 'required|integer',
            'protein' => 'required|numeric',
            'karbohidrat' => 'required|numeric',
            'lemak' => 'required|numeric',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('menu', 'public');
        }

        MenuMakanan::create([
            'kategori_id' => $request->kategori_id,
            'nama_menu' => $request->nama_menu,
            'kalori' => $request->kalori,
            'protein' => $request->protein,
            'karbohidrat' => $request->karbohidrat,
            'lemak' => $request->lemak,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar,
        ]);

        return redirect()->route('menu-makanan.index')
                ->with('success', 'Menu makanan berhasil ditambahkan.');
    }
        /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu = MenuMakanan::findOrFail($id);

        $kategori = KategoriMakanan::all();

        return view('admin.menu_makanan.edit', compact('menu', 'kategori'));
    }
        /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_menu' => 'required|max:100',
            'kalori' => 'required|integer',
            'protein' => 'required|numeric',
            'karbohidrat' => 'required|numeric',
            'lemak' => 'required|numeric',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $menu = MenuMakanan::findOrFail($id);

        if ($request->hasFile('gambar')) {

            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }

            $menu->gambar = $request->file('gambar')->store('menu', 'public');
        }

        $menu->update([
            'kategori_id' => $request->kategori_id,
            'nama_menu' => $request->nama_menu,
            'kalori' => $request->kalori,
            'protein' => $request->protein,
            'karbohidrat' => $request->karbohidrat,
            'lemak' => $request->lemak,
            'deskripsi' => $request->deskripsi,
            'gambar' => $menu->gambar,
        ]);

        return redirect()->route('menu-makanan.index')
                ->with('success', 'Menu makanan berhasil diubah.');
    }
        /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = MenuMakanan::findOrFail($id);

        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();

        return redirect()->route('menu-makanan.index')
                ->with('success', 'Menu makanan berhasil dihapus.');
    }
}