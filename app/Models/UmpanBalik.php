<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UmpanBalik extends Model
{
    use HasFactory;

    protected $table = 'umpan_balik';
    protected $primaryKey = 'id_umpan_balik';

    protected $fillable = [
        'id_aspirasi',
        'id_admin',
        'isi_umpan_balik',
        'tanggal_balas',
    ];

    protected $casts = [
        'tanggal_balas' => 'date',
    ];

    // Relationships
    public function aspirasi()
    {
        return $this->belongsTo(Aspirasi::class, 'id_aspirasi', 'id_aspirasi');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_admin');
    }
}