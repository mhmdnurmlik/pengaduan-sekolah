<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use Illuminate\Http\Request;

class AspirasiController extends Controller
{
    public function getAspirasiByFilter(Request $request)
    {
        $query = Aspirasi::with(['user', 'kategori']);

        // Array untuk filter
        $filters = [];
        
        if ($request->has('tanggal')) {
            $filters['tanggal'] = $request->tanggal;
            $query->byTanggal($request->tanggal);
        }

        if ($request->has('bulan') && $request->has('tahun')) {
            $filters['bulan'] = $request->bulan;
            $filters['tahun'] = $request->tahun;
            $query->byBulan($request->bulan, $request->tahun);
        }

        if ($request->has('siswa')) {
            $filters['siswa'] = $request->siswa;
            $query->bySiswa($request->siswa);
        }

        if ($request->has('kategori')) {
            $filters['kategori'] = $request->kategori;
            $query->byKategori($request->kategori);
        }

        $aspirasi = $query->get();

        return response()->json([
            'success' => true,
            'data' => $aspirasi,
            'filters' => $filters,
            'count' => $aspirasi->count(),
        ]);
    }
}