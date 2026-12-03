<?php

namespace App\Repositories;

use App\Models\DetailHasilWawancara;
use Prettus\Repository\Eloquent\BaseRepository;

class DetailHasilWawancaraRepository extends BaseRepository
{
    public function model()
    {
        return DetailHasilWawancara::class;
    }

    public function boot()
    {
        //
    }

    public function updateOrCreateAssessment(array $attributes, array $values)
    {
        return $this->model->updateOrCreate($attributes, $values);
    }
}
