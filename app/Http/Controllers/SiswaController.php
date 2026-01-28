<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\HistoriStatus;
class SiswaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'siswa']);
    }

    public function dashboard()
    {
        $totalAspirasi = Aspirasi::where('id_user', Auth::id())->count();
        $aspirasiPending = Aspirasi::where('id_user', Auth::id())->where('status', 'pending')->count();
        $aspirasiSelesai = Aspirasi::where('id_user', Auth::id())->where('status', 'selesai')->count();

        return view('siswa.dashboard', compact('totalAspirasi', 'aspirasiPending', 'aspirasiSelesai'));
    }

    public function formAspirasi()
    {
        $kategori = Kategori::all();
        return view('siswa.form-aspirasi', compact('kategori'));
    }

    public function storeAspirasi(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul' => 'required|string|max:200',
            'isi_aspirasi' => 'required|string|min:20',
        ]);

        Aspirasi::create([
            'id_user' => Auth::id(),
            'id_kategori' => $request->id_kategori,
            'judul' => $request->judul,
            'isi_aspirasi' => $request->isi_aspirasi,
            'tanggal' => now(),
            'status' => 'pending',
        ]);

        // Simpan histori status awal
        $aspirasi = Aspirasi::latest()->first();
        HistoriStatus::create([
            'id_aspirasi' => $aspirasi->id_aspirasi,
            'status' => 'pending',
            'tanggal_update' => now(),
        ]);

        return redirect()->route('siswa.histori')->with('success', 'Aspirasi berhasil dikirim');
    }

    public function historiAspirasi()
    {
        $aspirasi = Aspirasi::with(['kategori', 'umpanBalik', 'historiStatus'])
            ->where('id_user', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('siswa.histori-aspirasi', compact('aspirasi'));
    }

    public function detailAspirasi($id)
    {
        $aspirasi = Aspirasi::with(['kategori', 'umpanBalik.admin', 'historiStatus'])
            ->where('id_user', Auth::id())
            ->findOrFail($id);

        return view('siswa.detail-aspirasi', compact('aspirasi'));
    }
}