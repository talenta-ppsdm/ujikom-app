<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_email_unique');
        });

        Schema::table('timekeeper', function (Blueprint $table) {
            $table->dropUnique('timekeeper_nip_unique');
        });

        if (DB::getDriverName() === 'sqlite') {
            DB::statement('CREATE UNIQUE INDEX users_email_unique_active ON users (email) WHERE deleted_at IS NULL');
            DB::statement('CREATE UNIQUE INDEX timekeeper_nip_unique_active ON timekeeper (nip) WHERE deleted_at IS NULL');

            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->index(['email', 'deleted_at'], 'users_email_deleted_at_index');
        });

        Schema::table('timekeeper', function (Blueprint $table) {
            $table->index(['nip', 'deleted_at'], 'timekeeper_nip_deleted_at_index');
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('DROP INDEX IF EXISTS users_email_unique_active');
            DB::statement('DROP INDEX IF EXISTS timekeeper_nip_unique_active');
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex('users_email_deleted_at_index');
            });

            Schema::table('timekeeper', function (Blueprint $table) {
                $table->dropIndex('timekeeper_nip_deleted_at_index');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $table->unique('email', 'users_email_unique');
        });

        Schema::table('timekeeper', function (Blueprint $table) {
            $table->unique('nip', 'timekeeper_nip_unique');
        });
    }
};
