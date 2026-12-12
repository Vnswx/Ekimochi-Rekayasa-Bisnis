# Deployment Railway — Persistensi Gambar & Konfigurasi

## 1. Railway Volume (WAJIB agar upload tidak hilang saat redeploy)

Container PHP-FPM bersifat *stateless*: `storage/app/public` (folder upload
produk/outlet/logo) ikut terhapus setiap redeploy kecuali dipasang volume.

**Setup di dashboard Railway (sekali saja):**

1. Buka project → tab **Volumes** → **New Volume**.
2. Mount path: `/var/www/html/storage` (harus persis; entrypoint sudah
   menyiapkan subfolder `app/public/products`, `app/public/outlets`, dsb).
3. Volume otomatis bertahan lintas deploy; file yang di-upload lewat admin
   panel tersimpan permanen.

Tanpa volume, entrypoint tetap menjalankan `cp -n` gambar bawaan dari
`public/images/homepage` ke `storage/app/public/products`, sehingga halaman
tetap tampil — tetapi upload admin hilang. Cek log container untuk baris:
`[entrypoint] WARNING: storage/ is not a volume mount`.

## 2. APP_URL (mixed content HTTPS)

Railway menyajikan aplikasi lewat HTTPS (proxy). Supaya `asset()`/`route()`
selalu menghasilkan `https://` (mencegah 13 gambar gagal + peringatan
"formulir tidak aman"):

- Set **APP_URL** di Railway → Variables ke domain production, contoh:
  `https://ekimochi.up.railway.app`
- Kode sudah memaksa skema HTTPS saat `APP_URL` diawali `https://`
  (`AppServiceProvider::boot`) dan `TrustProxies` mempercayai semua proxy,
  sehingga header `X-Forwarded-Proto` dibaca benar.

## 3. Environment variables penting

| Variabel | Nilai di Railway |
|---|---|
| `APP_URL` | `https://<domain>` (domain production) |
| `APP_KEY` | hasil `php artisan key:generate` |
| `DB_*` | kredensial MySQL Railway |
| `MIDTRANS_SERVER_KEY`, `MIDTRANS_IS_PRODUCTION` | kredensial payment |
| `RUN_SEED` | `false` untuk produksi (seeder idempotent jika diaktifkan) |

## 4. Perintah verifikasi

```bash
# Gambar terbaca dari volume (bukan dari image build)
php artisan tinker --execute="echo file_exists(storage_path('app/public/'.optional(App\Models\Product::first())->image)) ? 'OK' : 'MISSING';"

# Skema HTTPS aktif
php artisan tinker --execute="echo config('app.url');"
```
