<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $table = 'aspirasi';
    protected $primaryKey = 'id_aspirasi';

    protected $fillable = [
        'id_user',
        'id_kategori',
        'judul',
        'isi_aspirasi',
        'tanggal',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function umpanBalik()
    {
        return $this->hasMany(UmpanBalik::class, 'id_aspirasi', 'id_aspirasi');
    }

    public function historiStatus()
    {
        return $this->hasMany(HistoriStatus::class, 'id_aspirasi', 'id_aspirasi')->orderBy('tanggal_update', 'desc');
    }

    // Scopes
    public function scopeByTanggal($query, $tanggal)
    {
        return $query->whereDate('tanggal', $tanggal);
    }

    public function scopeByBulan($query, $bulan, $tahun)
    {
        return $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
    }

    public function scopeBySiswa($query, $userId)
    {
        return $query->where('id_user', $userId);
    }

    public function scopeByKategori($query, $kategoriId)
    {
        return $query->where('id_kategori', $kategoriId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}