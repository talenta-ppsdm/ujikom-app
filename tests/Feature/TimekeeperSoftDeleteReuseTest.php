<?php

namespace Tests\Feature;

use App\Models\Timekeeper;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimekeeperSoftDeleteReuseTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_and_nip_can_be_reused_after_timekeeper_and_user_are_soft_deleted(): void
    {
        $deletedUser = User::create([
            'name' => 'Timekeeper Lama',
            'email' => 'timekeeper@example.test',
            'password' => 'password',
            'nip' => '1234567890',
            'role' => 'timekeeper',
        ]);
        $deletedTimekeeper = Timekeeper::create([
            'user_id' => $deletedUser->id,
            'nip' => '1234567890',
            'nama' => 'Timekeeper Lama',
            'unit' => 'Unit Lama',
            'instansi' => 'Instansi Lama',
            'telepon' => '081234567890',
            'email' => 'timekeeper@example.test',
        ]);

        $deletedTimekeeper->delete();
        $deletedUser->delete();

        $activeUser = User::create([
            'name' => 'Timekeeper Baru',
            'email' => 'timekeeper@example.test',
            'password' => 'password',
            'nip' => '1234567890',
            'role' => 'timekeeper',
        ]);
        $activeTimekeeper = Timekeeper::create([
            'user_id' => $activeUser->id,
            'nip' => '1234567890',
            'nama' => 'Timekeeper Baru',
            'unit' => 'Unit Baru',
            'instansi' => 'Instansi Baru',
            'telepon' => '081234567891',
            'email' => 'timekeeper@example.test',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $activeUser->id,
            'email' => 'timekeeper@example.test',
            'deleted_at' => null,
        ]);
        $this->assertDatabaseHas('timekeeper', [
            'id' => $activeTimekeeper->id,
            'nip' => '1234567890',
            'deleted_at' => null,
        ]);
    }
}
