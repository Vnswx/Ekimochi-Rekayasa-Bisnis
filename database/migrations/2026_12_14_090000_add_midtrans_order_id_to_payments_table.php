<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `transaction_id` tetap dipakai sebagai order_id Midtrans untuk kanal Snap,
     * sedangkan QRIS (Core API) memakai nomor transaksi sendiri supaya QR yang
     * sudah pernah dibuat tidak bentrok. Kolom ini menyimpan order_id charge
     * yang sedang aktif sehingga webhook & polling status tahu harus menanyakan
     * transaksi yang mana ke Midtrans.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('midtrans_order_id')->nullable()->after('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('midtrans_order_id');
        });
    }
};
