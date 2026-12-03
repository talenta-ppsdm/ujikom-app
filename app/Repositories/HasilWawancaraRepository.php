<?php

namespace App\Repositories;

use App\Models\HasilWawancara;
use Prettus\Repository\Eloquent\BaseRepository;

class HasilWawancaraRepository extends BaseRepository
{
    public function model()
    {
        return HasilWawancara::class;
    }

    public function boot()
    {
        //
    }

    public function getByJadwalWithDetails(int $jadwalWawancaraId)
    {
        return $this->model
            ->with(['details', 'saranPengembangan'])
            ->where('jadwal_wawancara_id', $jadwalWawancaraId)
            ->first();
    }

    public function firstOrCreateDraft(int $jadwalWawancaraId)
    {
        return $this->model->firstOrCreate(
            ['jadwal_wawancara_id' => $jadwalWawancaraId],
            [
                'kesimpulan' => 'Dalam Proses',
                'keterangan' => 'Penilaian wawancara sedang berlangsung.',
            ]
        );
    }
}
