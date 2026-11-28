<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q'));
        $kategori = trim((string) $request->query('kategori'));

        $artikels = Artikel::query()
            ->when($cari !== '', fn ($q) => $q->where('judul', 'like', '%' . $cari . '%'))
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->latest()
            ->get();

        return view('artikel.index', compact('artikels', 'cari', 'kategori'));
    }

    public function create()
    {
        return view('artikel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Jaringan & Wi-Fi,Hardware,Software',
            'penulis' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        Artikel::create($request->all());

        return redirect()->route('artikel.index')
                         ->with('success', 'Artikel Solusi berhasil ditambahkan!');
    }

    public function edit(Artikel $artikel)
    {
        return view('artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:Jaringan & Wi-Fi,Hardware,Software',
            'penulis' => 'required|string|max:100',
            'deskripsi' => 'required|string',
        ]);

        $artikel->update($request->all());

        return redirect()->route('artikel.index')
                         ->with('success', 'Artikel Solusi berhasil diperbarui!');
    }

    public function destroy(Artikel $artikel)
    {
        $artikel->delete();
        return redirect()->route('artikel.index')
                         ->with('success', 'Artikel Solusi berhasil dihapus!');
    }
}