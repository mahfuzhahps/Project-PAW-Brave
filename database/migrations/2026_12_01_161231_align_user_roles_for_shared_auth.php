<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mahasiswa')->change();
        });

        DB::table('users')->where('role', 'user')->update(['role' => 'mahasiswa']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $adminBatch = DB::table('migrations')->where('migration', '2026_12_01_000100_add_role_to_users_table')->value('batch');
        $authBatch = DB::table('migrations')->where('migration', '2026_12_01_070741_add_role_to_users_table')->value('batch');
        $createdByAuth = $authBatch !== null && ($adminBatch === null || $authBatch < $adminBatch);

        Schema::table('users', function (Blueprint $table) use ($createdByAuth): void {
            $table->string('role', $createdByAuth ? 255 : 20)
                ->default($createdByAuth ? 'mahasiswa' : 'user')->change();
        });

        // Existing mahasiswa accounts are retained because their previous role cannot be recovered reliably.
    }
};
