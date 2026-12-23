<?php

namespace Tests\Feature;

use App\Enums\RoleUserEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PengumumanRecipientPickerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_does_not_render_the_full_participant_list(): void
    {
        $this->createPeserta(1, 'Nama Peserta Beban Uji');

        $response = $this->actingAs(new User(['role' => RoleUserEnum::ADMIN->value]))
            ->get(route('admin.pengumuman.index'));

        $response->assertOk()
            ->assertDontSee('Nama Peserta Beban Uji')
            ->assertSee(route('admin.pengumuman.peserta-search'))
            ->assertSee(route('admin.pengumuman.peserta-selected'))
            ->assertSee('Peserta terpilih')
            ->assertSee('Pilih Semua Peserta');
    }

    public function test_search_returns_at_most_twenty_participants(): void
    {
        for ($index = 1; $index <= 25; $index++) {
            $this->createPeserta($index, 'Peserta Pencarian ' . $index);
        }

        $response = $this->actingAs(new User(['role' => RoleUserEnum::ADMIN->value]))
            ->getJson(route('admin.pengumuman.peserta-search', ['q' => 'Peserta Pencarian']));

        $response->assertOk()
            ->assertJsonCount(20, 'data')
            ->assertJsonStructure([
                'data' => [
                    ['id', 'nama', 'nip', 'email'],
                ],
            ]);
    }

    public function test_selected_participant_lookup_returns_names_for_checked_entries(): void
    {
        $firstId = $this->createPeserta(1, 'Peserta Terpilih Satu');
        $secondId = $this->createPeserta(2, 'Peserta Terpilih Dua');

        $response = $this->actingAs(new User(['role' => RoleUserEnum::ADMIN->value]))
            ->getJson(route('admin.pengumuman.peserta-selected', [
                'ids' => [$firstId, $secondId],
            ]));

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.nama', 'Peserta Terpilih Satu')
            ->assertJsonPath('data.1.nama', 'Peserta Terpilih Dua');
    }

    public function test_edit_picker_uses_existing_recipient_ids(): void
    {
        $selectedPesertaId = $this->createPeserta(1, 'Peserta Penerima Lama');
        $this->createPeserta(2, 'Peserta Lain');
        $deletedPesertaId = $this->createPeserta(3, 'Peserta Dihapus');
        DB::table('peserta')->where('id', $deletedPesertaId)->update(['deleted_at' => now()]);
        $pengumumanId = DB::table('pengumuman')->insertGetId([
            'judul' => 'Pengumuman Lama',
            'konten' => 'Konten lama.',
            'status' => 'aktif',
            'tgl_terbit' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('pengumuman_peserta')->insert([
            'pengumuman_id' => $pengumumanId,
            'peserta_id' => $selectedPesertaId,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('pengumuman_peserta')->insert([
            'pengumuman_id' => $pengumumanId,
            'peserta_id' => $deletedPesertaId,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs(new User(['role' => RoleUserEnum::ADMIN->value]))
            ->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('data-selected-ids="[' . $selectedPesertaId . ']"', false)
            ->assertSee('data-recipient-selected-list', false)
            ->assertSee('data-form-id="editPengumumanForm-' . $pengumumanId . '"', false)
            ->assertSee('form="editPengumumanForm-' . $pengumumanId . '"', false);
    }

    public function test_store_supports_multiple_recipients_and_select_all_exclusions(): void
    {
        $excludedPesertaId = $this->createPeserta(1, 'Peserta Satu');
        $selectedPesertaId = $this->createPeserta(2, 'Peserta Dua');
        $this->createPeserta(3, 'Peserta Tiga');

        $this->actingAs(new User(['role' => RoleUserEnum::ADMIN->value]))
            ->post(route('admin.pengumuman.store'), [
                'judul' => 'Pengumuman Uji',
                'konten' => 'Konten pengumuman uji.',
                'tgl_terbit' => '2026-12-23',
                'select_all' => '0',
                'peserta_ids' => [$excludedPesertaId, $selectedPesertaId],
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $this->assertDatabaseCount('pengumuman_peserta', 2);

        $this->post(route('admin.pengumuman.store'), [
            'judul' => 'Pengumuman Semua',
            'konten' => 'Konten seluruh penerima.',
            'tgl_terbit' => '2026-12-23',
            'select_all' => '1',
            'peserta_exclude_ids' => [$excludedPesertaId],
        ])->assertRedirect(route('admin.pengumuman.index'));

        $this->assertDatabaseCount('pengumuman_peserta', 4);
        $this->assertDatabaseMissing('pengumuman_peserta', [
            'pengumuman_id' => 2,
            'peserta_id' => $excludedPesertaId,
        ]);
    }

    public function test_update_saves_added_recipients_without_losing_existing_selection(): void
    {
        $existingPesertaId = $this->createPeserta(1, 'Peserta Existing');
        $addedPesertaId = $this->createPeserta(2, 'Peserta Tambahan');
        $pengumumanId = DB::table('pengumuman')->insertGetId([
            'judul' => 'Pengumuman Awal',
            'konten' => 'Konten awal.',
            'status' => 'aktif',
            'tgl_terbit' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('pengumuman_peserta')->insert([
            'pengumuman_id' => $pengumumanId,
            'peserta_id' => $existingPesertaId,
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs(new User(['role' => RoleUserEnum::ADMIN->value]))
            ->put(route('admin.pengumuman.update', Crypt::encrypt($pengumumanId)), [
                'judul' => 'Pengumuman Diperbarui',
                'konten' => 'Konten diperbarui.',
                'tgl_terbit' => '2026-12-23',
                'select_all' => '0',
                'peserta_ids' => [$existingPesertaId, $addedPesertaId],
            ])
            ->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('success', 'Pengumuman berhasil diubah');

        $this->assertDatabaseHas('pengumuman_peserta', [
            'pengumuman_id' => $pengumumanId,
            'peserta_id' => $existingPesertaId,
        ]);
        $this->assertDatabaseHas('pengumuman_peserta', [
            'pengumuman_id' => $pengumumanId,
            'peserta_id' => $addedPesertaId,
        ]);
        $this->assertDatabaseCount('pengumuman_peserta', 2);
    }

    private function createPeserta(int $index, string $nama): int
    {
        return DB::table('peserta')->insertGetId([
            'nama' => $nama,
            'nip' => str_pad((string) $index, 18, '0', STR_PAD_LEFT),
            'golongan' => 'III/a',
            'jabatan' => 'Jabatan',
            'unit' => 'Unit',
            'instansi' => 'Instansi',
            'telepon' => '08123456789',
            'email' => 'peserta-' . $index . '@example.test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
