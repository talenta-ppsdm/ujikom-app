<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailHasilWawancara extends Model
{
    use SoftDeletes;

    protected $table = 'detail_hasil_wawancara';
    protected $fillable = [
        'hasil_wawancara_id',
        'kompetensi_teknis_id',
        'uraian_evidence',
        'syarat',
        'hasil_asessment',
        'gap'
    ];

    public function hasilWawancara()
    {
        return $this->belongsTo(HasilWawancara::class);
    }

    public function kompetensiTeknis()
    {
        return $this->belongsTo(KompetensiTeknis::class);
    }
}
