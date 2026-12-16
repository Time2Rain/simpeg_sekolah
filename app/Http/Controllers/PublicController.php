<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Pegawai;
use App\Models\MediaSosial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    /**
     * Homepage
     */
    public function index()
    {
        $data = [
            'totalPegawai' => Pegawai::where('status_aktif', 'aktif')->count(),
            'totalGuru' => Pegawai::where('status_aktif', 'aktif')
                ->whereHas('statusSaatIni', function($q) {
                    $q->where('jabatan', 'like', '%Guru%');
                })->count(),
            'latestBerita' => Berita::terbit()
                ->publik()
                ->latest('diterbitkan_pada')
                ->limit(3)
                ->get(),
            'latestGaleri' => Galeri::publik()
                ->latest('tanggal_kegiatan')
                ->take(6)
                ->get(),
        ];

        return view('public.index', $data);
    }

    /**
     * Profil Sekolah
     */
    public function profil()
    {
        // Get pegawai by status
        $pegawaiByStatus = Pegawai::where('status_aktif', 'aktif')
            ->whereHas('statusSaatIni')
            ->with('statusSaatIni')
            ->get()
            ->groupBy(fn($pegawai) => $pegawai->statusSaatIni->jenis_status)
            ->map(function($group, $key) {
                return (object)[
                    'nama' => $key,
                    'total' => $group->count()
                ];
            });

        // Get pegawai by golongan
        $pegawaiByGolongan = Pegawai::where('status_aktif', 'aktif')
            ->whereHas('statusSaatIni')
            ->with('statusSaatIni')
            ->get()
            ->filter(fn($pegawai) => !empty($pegawai->statusSaatIni->pangkat_golongan))
            ->groupBy(fn($pegawai) => $pegawai->statusSaatIni->pangkat_golongan)
            ->map(function($group, $key) {
                return (object)[
                    'nama' => $key,
                    'total' => $group->count()
                ];
            });

        $data = [
            'totalPegawai' => Pegawai::where('status_aktif', 'aktif')->count(),
            'pegawaiByStatus' => $pegawaiByStatus,
            'pegawaiByGolongan' => $pegawaiByGolongan,
        ];

        return view('public.profil', $data);
    }

    /**
     * Daftar Pegawai
     */
    public function pegawai(Request $request)
    {
        $query = Pegawai::where('status_aktif', 'aktif')
            ->with(['statusSaatIni']);

        // Filter by status kepegawaian
        if ($request->has('status') && $request->status) {
            $query->whereHas('statusSaatIni', function($q) use ($request) {
                $q->where('jenis_status', $request->status);
            });
        }

        // Filter by jabatan
        if ($request->has('jabatan') && $request->jabatan) {
            $query->whereHas('statusSaatIni', function($q) use ($request) {
                $q->where('jabatan', 'like', "%{$request->jabatan}%");
            });
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $pegawai = $query->orderBy('nama_lengkap')->paginate(20);

        return view('public.pegawai', compact('pegawai'));
    }

    /**
     * Berita List
     */
    public function berita(Request $request)
    {
        $query = Berita::terbit()
            ->publik()
            ->with(['pembuat']);

        // Filter by kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('ringkasan', 'like', "%{$search}%")
                  ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        $berita = $query->latest('diterbitkan_pada')->paginate(12);

        return view('public.berita.index', compact('berita'));
    }

    /**
     * Berita Detail
     */
    public function beritaShow($slug)
    {
        $berita = Berita::where('slug', $slug)
            ->terbit()
            ->publik()
            ->with(['pembuat'])
            ->firstOrFail();

        // Related berita
        $relatedBerita = Berita::terbit()
            ->publik()
            ->where('kategori', $berita->kategori)
            ->where('id', '!=', $berita->id)
            ->latest('diterbitkan_pada')
            ->take(3)
            ->get();

        return view('public.berita.show', compact('berita', 'relatedBerita'));
    }

    /**
     * Galeri
     */
    public function galeri(Request $request)
    {
        $query = Galeri::publik();

        // Filter by kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori', $request->kategori);
        }

        $galeri = $query->latest('tanggal_kegiatan')->paginate(12);

        return view('public.galeri', compact('galeri'));
    }

    /**
     * Kontak
     */
    public function kontak()
    {
        $mediaSosial = MediaSosial::aktif()->get();

        return view('public.kontak', compact('mediaSosial'));
    }
}
