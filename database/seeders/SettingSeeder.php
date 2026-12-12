<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Nilai bawaan pengaturan website. Dipakai seluruh halaman lewat
 * Setting::get() / view composer, jadi wajib di-seed sebelum halaman dibuka.
 */
class SettingSeeder extends Seeder
{
    /**
     * @var array<string, string|null>
     */
    private const DEFAULTS = [
        'store_name' => 'Ekimochi',
        'store_tagline' => 'Mochi lembut premium dengan isian buah segar dan lelehan cokelat pilihan.',
        'logo_path' => null,
        'favicon_path' => null,
        'contact_email' => 'halo@ekimochi.id',
        'contact_phone' => '+62 812-3456-7890',
        'contact_address' => 'Senayan City Lt. LG, Jakarta Selatan',
        'social_instagram' => 'https://instagram.com/ekimochi',
        'social_tiktok' => 'https://tiktok.com/@ekimochi',
        'social_whatsapp' => '6281234567890',
    ];

    public function run(): void
    {
        foreach (self::DEFAULTS as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $this->command?->info('Pengaturan website bawaan siap.');
    }
}
