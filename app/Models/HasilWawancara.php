<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HasilWawancara extends Model
{
    use SoftDeletes;

    protected $table = 'hasil_wawancara';
    protected $fillable = [
        'jadwal_wawancara_id',
        'kesimpulan',
        'keterangan',
        'saran_pengembangan',
    ];

    public function jadwalWawancara()
    {
        return $this->belongsTo(JadwalWawancara::class);
    }

    public function details()
    {
        return $this->hasMany(DetailHasilWawancara::class);
    }
}
