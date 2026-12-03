<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Timekeeper extends Model
{
    use SoftDeletes;
    
    protected $table = 'timekeeper';

    protected $fillable = [
        'nip',
        'nama',
        'unit',
        'instansi',
        'telepon',
        'email',
        'user_id',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
