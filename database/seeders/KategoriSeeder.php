<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            [
                'nama_kategori' => 'Fasilitas Kelas',
                'keterangan' => 'Pengaduan terkait fasilitas di dalam kelas seperti meja, kursi, papan tulis, dll',
            ],
            [
                'nama_kategori' => 'Toilet & Kamar Mandi',
                'keterangan' => 'Pengaduan terkait kondisi toilet dan kamar mandi',
            ],
            [
                'nama_kategori' => 'Laboratorium',
                'keterangan' => 'Pengaduan terkait fasilitas laboratorium komputer, kimia, fisika, dll',
            ],
            [
                'nama_kategori' => 'Perpustakaan',
                'keterangan' => 'Pengaduan terkait fasilitas dan koleksi perpustakaan',
            ],
            [
                'nama_kategori' => 'Lapangan Olahraga',
                'keterangan' => 'Pengaduan terkait kondisi lapangan dan peralatan olahraga',
            ],
            [
                'nama_kategori' => 'Kantin',
                'keterangan' => 'Pengaduan terkait fasilitas dan kebersihan kantin',
            ],
            [
                'nama_kategori' => 'Lainnya',
                'keterangan' => 'Pengaduan lainnya yang tidak termasuk kategori di atas',
            ],
        ];

        foreach ($kategori as $item) {
            Kategori::create($item);
        }
    }
}