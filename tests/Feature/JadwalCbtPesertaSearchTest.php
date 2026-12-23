<?php

namespace Tests\Feature;

use App\Enums\RoleUserEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class JadwalCbtPesertaSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_returns_at_most_twenty_matching_participants(): void
    {
        for ($index = 1; $index <= 25; $index++) {
            $this->createPeserta($index, 'Peserta CBT ' . $index);
        }

        $response = $this->actingAs(new User(['role' => RoleUserEnum::ADMIN->value]))
            ->getJson(route('admin.jadwal-cbt.peserta-search', ['q' => 'Peserta CBT']));

        $response->assertOk()
            ->assertJsonCount(20, 'data')
            ->assertJsonStructure([
                'data' => [
                    ['id', 'nama', 'nip', 'email'],
                ],
            ]);
    }

    public function test_search_matches_email_and_ignores_terms_shorter_than_two_characters(): void
    {
        $this->createPeserta(1, 'Nama Tidak Terkait', 'alamat-khusus@example.test');
        $this->actingAs(new User(['role' => RoleUserEnum::ADMIN->value]));

        $this->getJson(route('admin.jadwal-cbt.peserta-search', ['q' => 'alamat-khusus']))
            ->assertOk()
            ->assertJsonPath('data.0.email', 'alamat-khusus@example.test');

        $this->getJson(route('admin.jadwal-cbt.peserta-search', ['q' => 'a']))
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_non_admin_users_cannot_search_participants(): void
    {
        $this->actingAs(new User(['role' => RoleUserEnum::PESERTA->value]))
            ->getJson(route('admin.jadwal-cbt.peserta-search', ['q' => 'peserta']))
            ->assertForbidden();
    }

    private function createPeserta(int $index, string $nama, ?string $email = null): void
    {
        DB::table('peserta')->insert([
            'nama' => $nama,
            'nip' => str_pad((string) $index, 18, '0', STR_PAD_LEFT),
            'golongan' => 'III/a',
            'jabatan' => 'Jabatan',
            'unit' => 'Unit',
            'instansi' => 'Instansi',
            'telepon' => '08123456789',
            'email' => $email ?? 'peserta-' . $index . '@example.test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
