<?php

namespace Database\Seeders;

use App\Enums\RoleUserEnum;
use App\Models\Admin;
use App\Models\Penguji;
use App\Models\Peserta;
use App\Models\Timekeeper;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // User as Admin
        $admin = User::updateOrCreate(
            [
                'nip'   => '198501012010011001'
            ],[
                'name'     => 'Admin PPSDM',
                'password' => Hash::make('admin123'),
                'email' => 'admin@pkp.go.id',
                'role'     => RoleUserEnum::ADMIN->value,
            ]
        );

        Admin::updateOrCreate(
            [
                'nip' => '200106092025062015', 
            ],
            [
                'nama'      => 'Admin PPSDM',
                'telepon'   => '081318523690',
                'unit'      => 'Pusat Pengembangan Sumber Daya Manusia',
                'instansi'  => 'Kementerian Perumahan dan Kawasan Permukiman',
                'email'     => 'admin@pkp.go.id',
                'user_id'   => $admin->id,
            ]
        );

        // User as peserta
        $peserta = User::updateOrCreate(
            [
                'nip'   => '200106092025062015'
            ],[
                'name'     => 'Puteri Auli',
                'password' => Hash::make('Peserta2026'),
                'email'    => 'puteri@pkp.go.id',
                'role'     => RoleUserEnum::PESERTA->value,
            ]
        );

        Peserta::updateOrCreate(
            [
                'nip' => '200106092025062015', 
            ],
            [
                'nama'      => 'Puteri Aulia',
                'golongan'  => 'IIIa',
                'jabatan'   => 'Analis Sumber Daya Manusia Ahli Pertama',
                'unit'      => 'Pusat Pengembangan Sumber Daya Manusia',
                'instansi'  => 'Kementerian Perumahan dan Kawasan Permukiman',
                'telepon'   => '081345768764',
                'email'     => 'puteri@pkp.go.id',
                'user_id'   => $peserta->id,
            ]
        );

        // User as penguji
        $penguji = User::updateOrCreate(
            [
                'nip'   => '198706092025063857'
            ],[
                'name'     => 'Andra Zulfi, S.T., M.PWK.',
                'password' => Hash::make('pengujiJFPKP'),
                'email' => 'andraZ@pkp.go.id',
                'role'     => RoleUserEnum::PENGUJI->value,
            ]
        );

        Penguji::updateOrCreate(
            [
                'nip' => '198706092025063857', 
            ],
            [
                'nama'              => 'Andra Zulfi, S.T., M.PWK.',
                'golongan'          => 'IVa',
                'jabatan'           => 'Penata Kelola Perumahan Hali Madya',
                'unit'              => 'Direktorat Pembiayaan Lahan',
                'instansi'          => 'Kementerian Perumahan dan Kawasan Permukiman',
                'telepon'           => '081318764563',
                'email'             => 'andraZ@pkp.go.id',
                'bidang_keahlian'   => 'Pembiayaan perumahan',
                'user_id'           => $penguji->id,
            ]
        );

        // User as timekeeper
        $timekeeper = User::updateOrCreate(
            [
                'nip'   => '200008092025062015'
            ],[
                'name'     => 'Adeena Orlin, S.T.',
                'password' => Hash::make('Timekeeper123'),
                'email'    => 'adeena@pkp.go.id',
                'role'     => RoleUserEnum::TIMEKEEPER->value,
            ]
        );

        Timekeeper::updateOrCreate(
            [
                'nip' => '200008092025062015', 
            ],
            [
                'nama'              => 'Adeena Orlin, S.T.',
                'unit'              => 'Pusat Pengembangan Sumber Daya Manusia',
                'instansi'          => 'Kementerian Perumahan dan Kawasan Permukiman',
                'telepon'           => '081318676543',
                'email'             => 'adeena@pkp.go.id',
                'user_id'           => $timekeeper->id,
            ]
        );
    }
}
