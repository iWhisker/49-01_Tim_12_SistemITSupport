<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Gangguan;
use App\Models\Teknisi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $semuaGangguan = Gangguan::orderByDesc('id')->get();
        $semuaTeknisi  = Teknisi::orderByDesc('id')->get();
        $semuaArtikel  = Artikel::latest()->get();

        // Statistik ringkas
        $stats = [
            'total_gangguan' => $semuaGangguan->count(),
            'gangguan_high'  => $semuaGangguan->where('tingkat_prioritas', 'High')->count(),
            'total_teknisi'  => $semuaTeknisi->count(),
            'teknisi_net'    => $semuaTeknisi->where('keahlian', 'Network')->count(),
            'teknisi_db'     => $semuaTeknisi->where('keahlian', 'Database')->count(),
            'teknisi_hw'     => $semuaTeknisi->where('keahlian', 'Hardware')->count(),
            'total_artikel'  => $semuaArtikel->count(),
        ];

        // Peta korelasi kategori Gangguan -> Keahlian Teknisi & Kategori Artikel
        $petaKeahlian = [
            'Network'  => 'Network',
            'Hardware' => 'Hardware',
            'Software' => 'Database',
        ];
        $petaArtikel = [
            'Network'  => 'Jaringan & Wi-Fi',
            'Hardware' => 'Hardware',
            'Software' => 'Software',
        ];

        // Urutkan gangguan prioritas High di atas, ambil hingga 6 untuk panel korelasi
        $urutanPrioritas = ['High' => 1, 'Medium' => 2, 'Low' => 3];
        $korelasiGangguan = $semuaGangguan
            ->sortBy(fn ($g) => $urutanPrioritas[$g->tingkat_prioritas] ?? 9)
            ->take(6)
            ->map(function ($g) use ($semuaTeknisi, $semuaArtikel, $petaKeahlian, $petaArtikel) {
                $keahlianTerkait = $petaKeahlian[$g->kategori] ?? null;
                $kategoriArtikel = $petaArtikel[$g->kategori] ?? null;

                $teknisiCocok = $keahlianTerkait
                    ? $semuaTeknisi->where('keahlian', $keahlianTerkait)->values()
                    : collect();

                $artikelCocok = $kategoriArtikel
                    ? $semuaArtikel->where('kategori', $kategoriArtikel)->values()
                    : collect();

                return (object) [
                    'gangguan'         => $g,
                    'keahlian_terkait' => $keahlianTerkait,
                    'kategori_artikel' => $kategoriArtikel,
                    'teknisi_cocok'    => $teknisiCocok,
                    'artikel_cocok'    => $artikelCocok,
                ];
            });

        $teknisiTerbaru = $semuaTeknisi->take(4);
        $artikelTerbaru = $semuaArtikel->take(4);

        return view('dashboard', compact(
            'user',
            'stats',
            'korelasiGangguan',
            'teknisiTerbaru',
            'artikelTerbaru'
        ));
    }
}
