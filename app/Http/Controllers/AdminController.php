<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\UmpanBalik;
use App\Models\HistoriStatus;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function dashboard()
    {
        $totalAspirasi = Aspirasi::count();
        $aspirasiPending = Aspirasi::where('status', 'pending')->count();
        $aspirasiProses = Aspirasi::where('status', 'proses')->count();
        $aspirasiSelesai = Aspirasi::where('status', 'selesai')->count();

        return view('admin.dashboard', compact(
            'totalAspirasi',
            'aspirasiPending',
            'aspirasiProses',
            'aspirasiSelesai'
        ));
    }

    public function listAspirasi(Request $request)
    {
        $query = Aspirasi::with(['user', 'kategori']);

        // Filter per tanggal
        if ($request->has('tanggal') && $request->tanggal) {
            $query->byTanggal($request->tanggal);
        }

        // Filter per bulan
        if ($request->has('bulan') && $request->has('tahun')) {
            $query->byBulan($request->bulan, $request->tahun);
        }

        // Filter per siswa
        if ($request->has('siswa') && $request->siswa) {
            $query->bySiswa($request->siswa);
        }

        // Filter per kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->byKategori($request->kategori);
        }

        // Filter per status
        if ($request->has('status') && $request->status) {
            $query->byStatus($request->status);
        }

        $aspirasi = $query->orderBy('tanggal', 'desc')->paginate(10);
        $kategoriList = Kategori::all();
        $siswaList = User::where('role', 'siswa')->get();

        return view('admin.list-aspirasi', compact('aspirasi', 'kategoriList', 'siswaList'));
    }

    public function detailAspirasi($id)
    {
        $aspirasi = Aspirasi::with(['user', 'kategori', 'umpanBalik.admin', 'historiStatus'])
            ->findOrFail($id);

        return view('admin.detail-aspirasi', compact('aspirasi'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,proses,selesai,ditolak',
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        $oldStatus = $aspirasi->status;
        $aspirasi->status = $request->status;
        $aspirasi->save();

        // Simpan histori status
        HistoriStatus::create([
            'id_aspirasi' => $id,
            'status' => $request->status,
            'tanggal_update' => now(),
        ]);

        return redirect()->back()->with('success', 'Status berhasil diupdate dari ' . $oldStatus . ' ke ' . $request->status);
    }

    public function storeUmpanBalik(Request $request, $id)
    {
        $request->validate([
            'isi_umpan_balik' => 'required|string|min:10',
        ]);

        UmpanBalik::create([
            'id_aspirasi' => $id,
            'id_admin' => Auth::id(),
            'isi_umpan_balik' => $request->isi_umpan_balik,
            'tanggal_balas' => now(),
        ]);

        return redirect()->back()->with('success', 'Umpan balik berhasil dikirim');
    }

    public function laporan(Request $request)
    {
        $query = Aspirasi::with(['user', 'kategori']);

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $aspirasi = $query->get();
        
        // Statistik
        $stats = [
            'total' => $aspirasi->count(),
            'pending' => $aspirasi->where('status', 'pending')->count(),
            'proses' => $aspirasi->where('status', 'proses')->count(),
            'selesai' => $aspirasi->where('status', 'selesai')->count(),
            'ditolak' => $aspirasi->where('status', 'ditolak')->count(),
        ];

        $kategoriStats = $aspirasi->groupBy('id_kategori')->map->count();

        return view('admin.laporan', compact('aspirasi', 'stats', 'kategoriStats'));
    }
}