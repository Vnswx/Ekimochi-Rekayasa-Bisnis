<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Samakan status order lama (processing/ready/completed) dengan daftar
     * status resmi baru (pending/paid/shipped/done/cancelled) di data existing.
     */
    public function up(): void
    {
        DB::table('orders')
            ->where('status', 'processing')
            ->update(['status' => 'paid']);

        DB::table('orders')
            ->where('status', 'ready')
            ->update(['status' => 'shipped']);

        DB::table('orders')
            ->where('status', 'completed')
            ->update(['status' => 'done']);
    }

    public function down(): void
    {
        DB::table('orders')
            ->where('status', 'paid')
            ->update(['status' => 'processing']);

        DB::table('orders')
            ->where('status', 'shipped')
            ->update(['status' => 'ready']);

        DB::table('orders')
            ->where('status', 'done')
            ->update(['status' => 'completed']);
    }
};
