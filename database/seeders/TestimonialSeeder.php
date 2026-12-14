<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * Ulasan contoh untuk memperlihatkan rata-rata rating di beranda & halaman
 * produk. Hanya dibuat dari kombinasi user + produk yang benar-benar pernah
 * dibeli (order lunas), sesuai aturan bisnis testimoni.
 */
class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        if (Testimonial::exists()) {
            $this->command?->info('Testimoni contoh sudah ada, TestimonialSeeder dilewati.');
            return;
        }

        // Ambil pasangan (user, produk) dari order lunas yang bukan paket custom.
        $purchases = \Illuminate\Support\Facades\DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('payments', 'payments.order_id', '=', 'orders.id')
            ->where('payments.status', 'settlement')
            ->where('orders.status', '<>', Order::STATUS_CANCELLED)
            ->whereNotNull('order_items.product_id')
            ->select('orders.user_id', 'order_items.product_id')
            ->distinct()
            ->get();

        if ($purchases->isEmpty()) {
            $this->command?->warn('Tidak ada pembelian lunas, TestimonialSeeder dilewati.');
            return;
        }

        $reviews = [
            'Kulitnya kenyal banget, isian buahnya segar. Langganan pasti!',
            'Rasa manisnya pas, tidak bikin enek. Kemasan juga cantik.',
            'Cokelatnya lumer di mulut, recommended buat hadiah.',
            'Anak-anak suka sekali, teksturnya lembut dan tidak lengket.',
            'Pesan untuk acara kantor, semua puas. Pengiriman cepat dan rapi.',
            'Rasa premium, sebanding dengan harganya. Akan beli lagi.',
        ];

        $used = [];
        $created = 0;

        foreach ($purchases->shuffle()->take(18) as $purchase) {
            $key = $purchase->user_id . '-' . $purchase->product_id;

            if (isset($used[$key])) {
                continue;
            }

            $used[$key] = true;

            Testimonial::create([
                'user_id' => $purchase->user_id,
                'product_id' => $purchase->product_id,
                'rating' => mt_rand(4, 5),
                'comment' => $reviews[$created % count($reviews)],
            ]);

            $created++;
        }

        $this->command?->info("Testimoni contoh dibuat: {$created} ulasan.");
    }
}
