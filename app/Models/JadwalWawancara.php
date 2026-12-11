<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalWawancara extends Model
{
    protected $table = 'jadwal_wawancara';
    protected $fillable = [
        'peserta_id',
        'penguji_id',
        'timekeeper_id',
        'jadwal_ujian_id',
        'tanggal',
        'jam_mulai',
        'jam_mulai_aktual',
        'jam_selesai',
        'jam_selesai_aktual',
        'metode',
        'lokasi_link',
        'status',
        'kehadiran_penguji',
        'kehadiran_peserta',
        'dokumentasi',
    ];

    protected $casts = [
        'dokumentasi' => 'array',
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }

    public function penguji()
    {
        return $this->belongsTo(Penguji::class, 'penguji_id');
    }

    public function timekeeper()
    {
        return $this->belongsTo(Timekeeper::class, 'timekeeper_id');
    }

    public function jadwalUjian()
    {
        return $this->belongsTo(JadwalUjian::class, 'jadwal_ujian_id');
    }
}
