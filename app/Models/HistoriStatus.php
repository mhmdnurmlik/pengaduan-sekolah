<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriStatus extends Model
{
    use HasFactory;

    protected $table = 'histori_status';
    protected $primaryKey = 'id_histori';

    protected $fillable = [
        'id_aspirasi',
        'status',
        'tanggal_update',
    ];

    protected $casts = [
        'tanggal_update' => 'date',
    ];

    // Relationships
    public function aspirasi()
    {
        return $this->belongsTo(Aspirasi::class, 'id_aspirasi', 'id_aspirasi');
    }
}