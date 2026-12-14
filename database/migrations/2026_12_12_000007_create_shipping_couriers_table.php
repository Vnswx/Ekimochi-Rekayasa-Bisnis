<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kurir pengiriman dengan tarif dinamis: base fee + per km.
     */
    public function up(): void
    {
        Schema::create('shipping_couriers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->decimal('base_fee', 12, 2)->default(0);
            $table->decimal('per_km', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('courier_id')->nullable()->after('outlet_table_id')->constrained('shipping_couriers')->nullOnDelete();
            $table->string('tracking_number', 100)->nullable()->after('courier_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('courier_id');
            $table->dropColumn('tracking_number');
        });

        Schema::dropIfExists('shipping_couriers');
    }
};
