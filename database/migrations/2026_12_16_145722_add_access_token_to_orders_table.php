<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Aktifkan checkout tanpa login:
     * - user_id boleh NULL (order tamu).
     * - access_token dipakai untuk otorisasi halaman order/payment tamu
     *   (token disimpan di session saat checkout, bukan di URL).
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('access_token', 64)
                ->nullable()
                ->unique()
                ->after('user_id');
        });

        // MySQL: ubah user_id jadi nullable + FK tetap (hapus user tidak menghapus riwayat order)
        DB::statement('ALTER TABLE orders DROP FOREIGN KEY orders_user_id_foreign');
        DB::statement('ALTER TABLE orders MODIFY user_id BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE orders ADD CONSTRAINT orders_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL');
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['access_token']);
            $table->dropColumn('access_token');
        });

        DB::statement('ALTER TABLE orders DROP FOREIGN KEY orders_user_id_foreign');
        DB::statement('ALTER TABLE orders MODIFY user_id BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE orders ADD CONSTRAINT orders_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE');
    }
};
