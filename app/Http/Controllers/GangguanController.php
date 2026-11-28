<?php

namespace App\Http\Controllers;

use App\Models\Gangguan;
use Illuminate\Http\Request;

class GangguanController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q'));
        $kategori = trim((string) $request->query('kategori'));
        $prioritas = trim((string) $request->query('prioritas'));

        $gangguan = Gangguan::query()
            ->when($cari !== '', fn ($q) => $q->where('jenis_gangguan', 'like', '%' . $cari . '%'))
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->when($prioritas !== '', fn ($q) => $q->where('tingkat_prioritas', $prioritas))
            ->orderByDesc('id')
            ->get();

        return view('gangguan.index', compact('gangguan', 'cari', 'kategori', 'prioritas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis_gangguan'    => 'required|string|max:150',
            'kategori'          => 'required|in:Hardware,Software,Network',
            'tingkat_prioritas' => 'required|in:High,Medium,Low',
        ], [
            'required' => ':attribute wajib diisi.',
            'in'       => ':attribute tidak valid.',
        ], [
            'jenis_gangguan'    => 'Jenis Gangguan',
            'kategori'          => 'Kategori',
            'tingkat_prioritas' => 'Tingkat Prioritas',
        ]);

        Gangguan::create($data);

        return redirect()->route('gangguan.index')
            ->with('success', 'Gangguan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $item = Gangguan::findOrFail($id);
        $gangguan = Gangguan::orderByDesc('id')->get();
        $cari = '';
        $kategori = '';
        $prioritas = '';

        return view('gangguan.index', compact('gangguan', 'item', 'cari', 'kategori', 'prioritas'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'jenis_gangguan'    => 'required|string|max:150',
            'kategori'          => 'required|in:Hardware,Software,Network',
            'tingkat_prioritas' => 'required|in:High,Medium,Low',
        ], [
            'required' => ':attribute wajib diisi.',
            'in'       => ':attribute tidak valid.',
        ], [
            'jenis_gangguan'    => 'Jenis Gangguan',
            'kategori'          => 'Kategori',
            'tingkat_prioritas' => 'Tingkat Prioritas',
        ]);

        $item = Gangguan::findOrFail($id);
        $item->update($data);

        return redirect()->route('gangguan.index')
            ->with('success', 'Gangguan berhasil diubah!');
    }

    public function destroy($id)
    {
        Gangguan::findOrFail($id)->delete();

        return redirect()->route('gangguan.index')
            ->with('success', 'Gangguan berhasil dihapus!');
    }
}
