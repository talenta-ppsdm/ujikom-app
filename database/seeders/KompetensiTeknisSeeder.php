<?php

namespace Database\Seeders;

use App\Models\KompetensiTeknis;
use App\Models\UraianKompetensiTeknis;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KompetensiTeknisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kompetensi Teknis 1
        $komptensi1 = KompetensiTeknis::updateOrCreate(
            [
                'nama'   => 'penyelenggaraan mata rantai perumahan dan kawasan permukiman'
            ],[
                'deskripsi' => 'kemampuan memahami, menerapkan, menganalisis, mengevaluasi, dan mengembangkan kebijakan untuk mewujudkan mata rantai penyelenggaraan perumahan yang SMART (Specific, Measurable, Attainable, Relevant, Time-bound)',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        UraianKompetensiTeknis::insert([
            [
                'kompetensi_teknis_id'  => $komptensi1->id,
                'uraian'                => 'Mampu memahami mata rantai penyelenggaraan perumahan dan kawasan permukiman khususnya bagi Masyarakat Berpenghasilan Rendah ',
                'level'                 => 1,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi1->id,
                'uraian'                => 'Mampu melaksanakan kegiatan berlandaskan pada prinsip-prinsip penyelenggaraan perumahan dan kawasan permukiman yang telah ditetapkan ',
                'level'                 => 2,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi1->id,
                'uraian'                => 'Mampu menganalisis penerapan kebijakan- kebijakan dalam rangka terwujudnya mata rantai penyelenggaraan perumahan dan kawasan permukiman yang SMART',
                'level'                 => 3,
                'created_at'            => now(),
                'updated_at'            => now(),
                
            ],
            [
                'kompetensi_teknis_id'  => $komptensi1->id,
                'uraian'                => 'Mengevaluasi penerapan kebijakan-kebijakan mendukung terwujudnya mata rantai penyelenggaraan perumahan dan kawasan permukiman yang SMART',
                'level'                 => 4,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi1->id,
                'uraian'                => 'Mengembangkan konsep baru dalam penerapan mata rantai penyelenggaraan perumahan dan kawasan permukiman yang lebih efektif dan efisien',
                'level'                 => 5,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
        ]);

        // Kompetensi Teknis 2
        $komptensi2 = KompetensiTeknis::updateOrCreate(
            [
                'nama'   => 'penyusunan Norma, Standar, Prosedur, dan Kriteria'
            ],[
                'deskripsi' => 'Kemampuan untuk memahami, menyusun, menganalisis, mengevaluasi dan memberikan rekomendasi serta mengembangkan Norma, Standar, Prosedur, dan Kriteria',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        UraianKompetensiTeknis::insert([
            [
                'kompetensi_teknis_id'  => $komptensi2->id,
                'uraian'                => 'Memahami peraturan perundang-undangan dan prinsip-prinsip dasar penyusunan Norma, Standar, Prosedur, dan Kriteria',
                'level'                 => 1,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi2->id,
                'uraian'                => 'Melakukan penyusunan rancangan Norma, Standar,Prosedur, dan Kriteria',
                'level'                 => 2,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi2->id,
                'uraian'                => 'Menganalisis penyusunan Norma, Standar, Prosedur, dan Kriteria',
                'level'                 => 3,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi2->id,
                'uraian'                => 'Melakukan evaluasi penyusunan Norma, Standar, Prosedur, dan Kriteria',
                'level'                 => 4,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi2->id,
                'uraian'                => 'Mengembangkan Norma, Standar, Prosedur, dan Kriteria',
                'level'                 => 5,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
        ]);

        // Kompetensi Teknis 3
        $komptensi3 = KompetensiTeknis::updateOrCreate(
            [
                'nama'   => 'perencanaan teknis'
            ],[
                'deskripsi' => 'Kemampuan memahami, menerapkan, menganalisis, mengevaluasi, dan mengembangkan perencanaan teknis',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        UraianKompetensiTeknis::insert([
            [
                'kompetensi_teknis_id'  => $komptensi3->id,
                'uraian'                => 'memahami maksud dan tujuan serta tata cara perencanaan teknis',
                'level'                 => 1,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi3->id,
                'uraian'                => 'menerapkan tata cara perencanaan teknis',
                'level'                 => 2,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi3->id,
                'uraian'                => 'menganalisa produk keluaran perencanaan teknis',
                'level'                 => 3,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi3->id,
                'uraian'                => 'mengevaluasi metode penyusunan rencana teknis',
                'level'                 => 4,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $komptensi3->id,
                'uraian'                => 'mengembangkan inovasi teknologi dalam penyusunan rencana teknis',
                'level'                 => 5,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
        ]);

        // Kompetensi Teknis 4
        $kompetensi4 = KompetensiTeknis::updateOrCreate(
            [
                'nama'   => 'fasilitasi pemangku kepentingan'
            ],[
                'deskripsi' => 'Kemampuan memahami, mengidentifikasi kebutuhan dan menyiapkan bahan, menganalisis, melakukan evaluasi dan memberikan rekomendasi serta mengembangkan alternatif perlindungan terhadap pemangku kepentingan',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        UraianKompetensiTeknis::insert([
            [
                'kompetensi_teknis_id'  => $kompetensi4->id,
                'uraian'                => 'memahami peraturan perundang-undangan dan prinsip-prinsip dasar perlindungan terhadap pemangku kepentingan',
                'level'                 => 1,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi4->id,
                'uraian'                => 'melaksanakan perlindungan terhadap pemangku kepentingan',
                'level'                 => 2,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi4->id,
                'uraian'                => 'menganalisis perlindungan terhadap pemangku kepentingan',
                'level'                 => 3,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi4->id,
                'uraian'                => 'mengevaluasi pemberdayaan terhadap pelaku industri perumahan dan masyarakat',
                'level'                 => 4,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi4->id,
                'uraian'                => 'mengembangkan alternatif pemberdayaan terhadap pelaku industri perumahan dan masyarakat',
                'level'                 => 5,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
        ]);

        // Kompetensi Teknis 5
        $kompetensi5 = KompetensiTeknis::updateOrCreate(
            [
                'nama'   => 'pengendalian penyelenggaraan perumahan dan kawasan permukiman'
            ],[
                'deskripsi' => 'Kemampuan memahami, mengidentifikasi kebutuhan dan menyiapkan bahan, menganalisis, melakukan evaluasi dan memberikan rekomendasi serta mengembangkan Pengendalian Penyelenggaraan Perumahan (bangun baru, perbaikan, peningkatan kualitas atau pengembangan/ekspansi)',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        UraianKompetensiTeknis::insert([
            [
                'kompetensi_teknis_id'  => $kompetensi5->id,
                'uraian'                => 'memahami peraturan perundang-undangan dan prinsip-prinsip dasar Pengendalian Penyelenggaraan Perumahan',
                'level'                 => 1,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi5->id,
                'uraian'                => 'melaksanakan pembinaan pengendalian penyelenggaraan perumahan ',
                'level'                 => 2,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi5->id,
                'uraian'                => 'menganalisis pembinaan pengendalian penyelenggaraan perumahan',
                'level'                 => 3,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi5->id,
                'uraian'                => 'mengevaluasi pembinaan pengendalian penyelenggaraan perumahan',
                'level'                 => 4,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi5->id,
                'uraian'                => 'mengembangkan alternatif pembinaan pengendalian penyelenggaraan perumahan',
                'level'                 => 5,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
        ]);

        // Kompetensi Teknis 6
        $kompetensi6 = KompetensiTeknis::updateOrCreate(
            [
                'nama'   => 'pemantauan dan evaluasi'
            ],[
                'deskripsi' => 'Kemampuan memahami, melaksanakan pemantauan dan evaluasi, menganalisa, mengevaluasi dan merekomendasikan perbaikan proses pemantauan dan evaluasi',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        UraianKompetensiTeknis::insert([
            [
                'kompetensi_teknis_id'  => $kompetensi6->id,
                'uraian'                => 'memahami mekanisme dan substansi pemantauan dan evaluasi',
                'level'                 => 1,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi6->id,
                'uraian'                => 'melaksanakan pemantauan dan evaluasi',
                'level'                 => 2,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi6->id,
                'uraian'                => 'menganalisa hasil pemantauan dan evaluasi',
                'level'                 => 3,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi6->id,
                'uraian'                => 'mengevaluasi hasil pemantauan dan evaluasi',
                'level'                 => 4,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
            [
                'kompetensi_teknis_id'  => $kompetensi6->id,
                'uraian'                => 'mengembangkan metode pemantauan dan evaluasi  ',
                'level'                 => 5,
                'created_at'            => now(),
                'updated_at'            => now(),
            ],
        ]);
    }
}
