<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaranPengembangan extends Model
{
    use SoftDeletes;

    protected $table = 'saran_pengembangan';
    protected $fillable = [
        'hasil_wawancara_id',
        'saran'
    ];

    public function hasilWawancara()
    {
        return $this->belongsTo(HasilWawancara::class);
    }
}
