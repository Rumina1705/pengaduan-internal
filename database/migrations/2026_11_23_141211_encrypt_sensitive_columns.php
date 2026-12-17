<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Enkripsi data sensitif yang ada dan sesuaikan tipe kolom untuk payload terenkripsi.
     */
    public function up(): void
    {
        // Perbesar kolom yang akan menyimpan ciphertext (encrypted cast lebih panjang dari plaintext)
        Schema::table('users', function (Blueprint $table) {
            $table->text('name')->change();
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->text('title')->change();
            $table->text('evidence_path')->nullable()->change();
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->text('ip_address')->nullable()->change();
            $table->text('user_agent')->nullable()->change();
            $table->text('url')->nullable()->change();
            $table->text('properties')->nullable()->change();
        });

        // Enkripsi data existing (plaintext -> encrypted). Lewati jika sudah terenkripsi.
        $this->encryptColumn('users', 'name');
        $this->encryptColumn('complaints', 'title');
        $this->encryptColumn('complaints', 'body');
        $this->encryptColumn('complaints', 'response');
        $this->encryptColumn('complaints', 'evidence_path');
        $this->encryptColumn('activity_logs', 'description');
        $this->encryptColumn('activity_logs', 'ip_address');
        $this->encryptColumn('activity_logs', 'user_agent');
        $this->encryptColumn('activity_logs', 'url');
        $this->encryptJsonColumn('activity_logs', 'properties');
    }

    /**
     * Kembalikan best-effort (decrypt). Kolom dikembalikan ke tipe semula yang aman.
     */
    public function down(): void
    {
        $this->decryptColumn('users', 'name');
        $this->decryptColumn('complaints', 'title');
        $this->decryptColumn('complaints', 'body');
        $this->decryptColumn('complaints', 'response');
        $this->decryptColumn('complaints', 'evidence_path');
        $this->decryptColumn('activity_logs', 'description');
        $this->decryptColumn('activity_logs', 'ip_address');
        $this->decryptColumn('activity_logs', 'user_agent');
        $this->decryptColumn('activity_logs', 'url');
        $this->decryptJsonColumn('activity_logs', 'properties');

        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->change();
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->string('title')->change();
            $table->string('evidence_path')->nullable()->change();
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->change();
            $table->string('user_agent')->nullable()->change();
            $table->string('url')->nullable()->change();
            $table->json('properties')->nullable()->change();
        });
    }

    private function encryptColumn(string $table, string $column): void
    {
        DB::table($table)->select('id', $column)->orderBy('id')->chunkById(100, function ($rows) use ($table, $column) {
            foreach ($rows as $row) {
                $value = $row->{$column};
                if ($value === null || $value === '') {
                    continue;
                }
                if ($this->isEncrypted($value)) {
                    continue;
                }
                DB::table($table)->where('id', $row->id)->update([
                    $column => Crypt::encryptString((string) $value),
                ]);
            }
        });
    }

    private function decryptColumn(string $table, string $column): void
    {
        DB::table($table)->select('id', $column)->orderBy('id')->chunkById(100, function ($rows) use ($table, $column) {
            foreach ($rows as $row) {
                $value = $row->{$column};
                if ($value === null || $value === '') {
                    continue;
                }
                if (!$this->isEncrypted($value)) {
                    continue;
                }
                try {
                    DB::table($table)->where('id', $row->id)->update([
                        $column => Crypt::decryptString($value),
                    ]);
                } catch (\Throwable $e) {
                    // Lewati jika gagal decrypt
                }
            }
        });
    }

    private function encryptJsonColumn(string $table, string $column): void
    {
        DB::table($table)->select('id', $column)->orderBy('id')->chunkById(100, function ($rows) use ($table, $column) {
            foreach ($rows as $row) {
                $value = $row->{$column};
                if ($value === null || $value === '') {
                    continue;
                }
                if (is_string($value) && $this->isEncrypted($value)) {
                    continue;
                }
                // Simpan sebagai encrypted JSON string (kompatibel dengan cast encrypted:array)
                $plain = is_string($value) ? $value : json_encode($value);
                DB::table($table)->where('id', $row->id)->update([
                    $column => Crypt::encryptString($plain),
                ]);
            }
        });
    }

    private function decryptJsonColumn(string $table, string $column): void
    {
        DB::table($table)->select('id', $column)->orderBy('id')->chunkById(100, function ($rows) use ($table, $column) {
            foreach ($rows as $row) {
                $value = $row->{$column};
                if ($value === null || $value === '' || !is_string($value) || !$this->isEncrypted($value)) {
                    continue;
                }
                try {
                    $decrypted = Crypt::decryptString($value);
                    // Pastikan valid JSON untuk kolom json
                    json_decode($decrypted);
                    DB::table($table)->where('id', $row->id)->update([$column => $decrypted]);
                } catch (\Throwable $e) {
                    // Lewati jika gagal decrypt
                }
            }
        });
    }

    private function isEncrypted(string $value): bool
    {
        try {
            Crypt::decryptString($value);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }
};
