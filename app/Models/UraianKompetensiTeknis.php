<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UraianKompetensiTeknis extends Model
{
    use SoftDeletes;

    protected $table = 'uraian_kompetensi_teknis';
    protected $fillable = [
        'kompetensi_teknis_id',
        'uraian',
        'level'
    ];

    public function kompetensiTeknis()
    {
        return $this->belongsTo(KompetensiTeknis::class);
    }
}
