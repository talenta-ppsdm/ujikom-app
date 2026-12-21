<?php
    
namespace App\Repositories;
    
use Prettus\Repository\Eloquent\BaseRepository;
use App\Models\{JadwalWawancara};
    
class JadwalWawancaraRepository extends BaseRepository
{
    /**
     * Specify the model class name.
     *
     * @return string
     */
    public function model()
    {
        return JadwalWawancara::class;
    }

    /**
     * Boot up the repository, pushing criteria.
     *
     * @throws \Prettus\Repository\Exceptions\RepositoryException
     */
    public function boot()
    {
        // Add your boot logic here
    }

    public function getByPesertaJadwalAndStatus(int $idPeserta, int $idJadwalUjian, string $status)
    {
        return $this->model->where(
            [
                'peserta_id'        => $idPeserta,
                'jadwal_ujian_id'   => $idJadwalUjian,
                'status'            => $status
            ]
        );
    }

    public function getByPeserta(int $idPeserta)
    {
        return $this->model->where('peserta_id', $idPeserta);
    }

    public function getByJadwalUjian(int $idJadwalUjian)
    {
        return $this->model->where('jadwal_ujian_id', $idJadwalUjian);
    }

    public function getByPenguji(int $idPenguji)
    {
        return $this->model->where('penguji_id', $idPenguji);
    }
    
    public function getByPengujiAndStatus(int $idPenguji, string $status)
    {
        return $this->model->where('penguji_id', $idPenguji)->where('status', $status);
    }

    public function getTodayScheduleByPenguji(int $idPenguji)
    {
        return $this->model->where('penguji_id', $idPenguji)->whereDate('tanggal', now()->toDateString());
    }

    public function getTodayScheduleByTimekeeper(int $idTimekeeper)
    {
        return $this->model->where('timekeeper_id', $idTimekeeper)->whereDate('tanggal', now()->toDateString());
    }

    public function getByTimekeeper(int $idTimekeeper)
    {
        return $this->model->where('timekeeper_id', $idTimekeeper);
    }

    public function getTodayScheduleByTimekeeperAndStatus(int $idTimekeeper, string $status)
    {
        return $this->model->where('timekeeper_id', $idTimekeeper)
            ->where('status', $status)
            ->whereDate('tanggal', now()->toDateString());
    }
}