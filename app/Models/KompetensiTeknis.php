<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KompetensiTeknis extends Model
{
    use SoftDeletes;
    
    protected $table = 'kompetensi_teknis';

    protected $fillable = [
        'nama',
        'deskripsi'
    ];
}
