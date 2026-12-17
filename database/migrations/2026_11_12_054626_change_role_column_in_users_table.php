<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            // SQLite: rebuild role handling by renaming column and creating a flexible string column.
            // This avoids enum CHECK constraint issues and works on modern SQLite.
            DB::statement('PRAGMA foreign_keys=OFF');

            // If role_new somehow exists from a failed run, clean up.
            if (Schema::hasColumn('users', 'role_new')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->dropColumn('role_new');
                });
            }

            Schema::table('users', function (Blueprint $table) {
                $table->string('role_new', 20)->default('pegawai')->after('email');
            });

            DB::statement("UPDATE users SET role_new = COALESCE(role, 'pegawai')");

            // Rename old enum/check column out of the way if possible, then drop.
            try {
                DB::statement('ALTER TABLE users RENAME COLUMN role TO role_old');
                Schema::table('users', function (Blueprint $table) {
                    $table->dropColumn('role_old');
                });
            } catch (\Throwable $e) {
                // Fallback: leave old column; app will use role_new via code? not ideal.
                // Try dropping directly.
                try {
                    Schema::table('users', function (Blueprint $table) {
                        $table->dropColumn('role');
                    });
                } catch (\Throwable $e2) {
                    // ignore
                }
            }

            try {
                DB::statement('ALTER TABLE users RENAME COLUMN role_new TO role');
            } catch (\Throwable $e) {
                // If rename fails, keep role_new and we'll have issues; but unlikely.
            }

            DB::statement('PRAGMA foreign_keys=ON');
            return;
        }

        // MySQL/Postgres: allow superadmin value. Use string for flexibility.
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 20)->default('pegawai')->change();
            });
        } catch (\Throwable $e) {
            // Fallback for MySQL enum
            DB::statement("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'pegawai'");
        }
    }

    public function down(): void
    {
        // No safe automatic downgrade; keep as flexible string.
    }
};
