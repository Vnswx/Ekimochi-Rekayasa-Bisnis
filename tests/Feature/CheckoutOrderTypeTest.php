<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\OutletTable;
use App\Models\Product;
use App\Models\ShippingCourier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * Alur checkout untuk tiga metode pembelian: dine in (scan QR atau pilih meja
 * manual), take away (pilih outlet), dan delivery (kurir + alamat).
 */
class CheckoutOrderTypeTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private User $lain;
    private Product $product;
    private Outlet $outlet;
    private OutletTable $table;
    private ShippingCourier $courier;

    protected function setUp(): void
    {
        parent::setUp();

        // APP_URL proyek memakai subfolder (.../public), request pengujian
        // dibuat dari root, jadi root URL dipaksa ke host saja.
        URL::forceRootUrl('http://localhost');

        $this->user = $this->makeUser();
        $this->lain = $this->makeUser();

        $category = Category::create(['name' => 'Mochi']);

        $this->product = Product::create([
            'name' => 'Mochi Ichigo Daifuku',
            'sku' => 'MCH-001',
            'category_id' => $category->id,
            'price' => 10000,
            'stock' => 50,
            'unit' => 'box',
            'status' => 'active',
        ]);

        $this->outlet = Outlet::create([
            'name' => 'Ekimochi Senayan City',
            'address' => 'Jl. Asia Afrika No. 8',
            'city' => 'Jakarta',
            'phone' => '0211234567',
            'latitude' => -6.22578800,
            'longitude' => 106.79947800,
            'is_active' => true,
        ]);

        $this->table = OutletTable::create([
            'outlet_id' => $this->outlet->id,
            'table_number' => '01',
            'qr_token' => 'tok-meja-01',
            'is_active' => true,
        ]);

        $this->courier = ShippingCourier::create([
            'name' => 'GoSend Chilled',
            'base_fee' => 20000,
            'per_km' => 2000,
            'is_active' => true,
        ]);
    }

    private function makeUser(): User
    {
        static $i = 0;
        $i++;

        return User::create([
            'name' => 'Pelanggan ' . $i,
            'username' => 'pelanggan' . $i . uniqid(),
            'email' => 'pelanggan' . $i . uniqid() . '@example.com',
            'password' => 'password',
            'role' => 'user',
        ]);
    }

    private function keranjang(array $isi = null): array
    {
        return ['cart' => $isi ?? [$this->product->id => 2]];
    }

    private function dataPelanggan(array $override = []): array
    {
        return array_merge([
            'customer_name' => 'Budi Mochi',
            'customer_email' => 'budi@example.com',
            'customer_phone' => '08123456789',
        ], $override);
    }

    private function isiKeranjang(): self
    {
        return $this->withSession($this->keranjang());
    }

    // ---------------------------------------------------------------------
    // Tampilan checkout
    // ---------------------------------------------------------------------

    public function test_halaman_checkout_menampilkan_tiga_metode_pembelian(): void
    {
        $response = $this->actingAs($this->user)->withSession($this->keranjang())->get('/checkout');

        $response->assertOk();
        $response->assertSee('Metode Pembelian');
        $response->assertSee('Dine In');
        $response->assertSee('Take Away');
        $response->assertSee('Delivery');
        $response->assertSee('name="order_type" value="dine_in"', false);
        $response->assertSee('name="order_type" value="take_away"', false);
        $response->assertSee('name="order_type" value="delivery"', false);
    }

    /**
     * Bug yang dilaporkan: memilih Dine In / Take Away membuat sisa form
     * (data pembeli + tombol submit) ikut tersembunyi karena markup-nya
     * berada di dalam blok x-show milik Delivery.
     */
    public function test_form_pembeli_dan_tombol_submit_berada_di_luar_blok_delivery(): void
    {
        $response = $this->actingAs($this->user)->withSession($this->keranjang())->get('/checkout');
        $response->assertOk();

        $doc = new \DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML($response->getContent());
        libxml_clear_errors();
        $xpath = new \DOMXPath($doc);

        $submit = $xpath->query('//button[@type="submit"]')->item(0);
        $this->assertNotNull($submit, 'Tombol submit checkout tidak ditemukan.');

        $nama = $xpath->query('//input[@id="customer_name"]')->item(0);
        $this->assertNotNull($nama, 'Field nama pembeli tidak ditemukan.');

        $blokDineIn = $xpath->query('//*[@x-show="orderType === \'dine_in\'"]');
        $blokDelivery = $xpath->query('//*[@x-show="orderType === \'delivery\'"]');
        $this->assertSame(1, $blokDineIn->length, 'Harus ada tepat satu blok dine in.');
        $this->assertGreaterThanOrEqual(1, $blokDelivery->length, 'Blok delivery tidak ditemukan.');

        foreach ([$nama, $submit] as $node) {
            foreach ($blokDineIn as $blok) {
                $this->assertFalse(
                    $this->beradaDiDalam($node, $blok),
                    'Data pembeli/tombol submit tidak boleh berada di dalam blok dine in.'
                );
            }

            foreach ($blokDelivery as $blok) {
                $this->assertFalse(
                    $this->beradaDiDalam($node, $blok),
                    'Data pembeli/tombol submit tidak boleh berada di dalam blok delivery — kalau iya, form hilang saat memilih Dine In/Take Away.'
                );
            }
        }
    }

    public function test_tipe_pesanan_dari_query_string_dipilih_otomatis(): void
    {
        $response = $this->actingAs($this->user)->withSession($this->keranjang())
            ->get('/checkout?type=take_away');

        $response->assertOk();
        $this->assertStringContainsString('orderType: "take_away"', $response->getContent());
    }

    public function test_scan_qr_meja_menjadikan_dine_in_pilihan_awal(): void
    {
        $this->actingAs($this->user)->withSession($this->keranjang())
            ->get('/scan/' . $this->table->qr_token)
            ->assertRedirect(route('checkout.index', ['qr' => $this->table->qr_token]));

        $response = $this->actingAs($this->user)->withSession($this->keranjang())
            ->get('/checkout?qr=' . $this->table->qr_token);

        $response->assertOk();
        $this->assertStringContainsString('orderType: "dine_in"', $response->getContent());
        $response->assertSee('Meja terdeteksi dari QR Code');
        $response->assertSee('name="qr_token" value="' . $this->table->qr_token . '"', false);
    }

    /** Tanpa QR, pelanggan harus tetap bisa memilih meja dine in dari halaman. */
    public function test_halaman_dine_in_tanpa_qr_menyediakan_pilihan_meja(): void
    {
        $response = $this->actingAs($this->user)->withSession($this->keranjang())
            ->get('/checkout?type=dine_in');

        $response->assertOk();
        $response->assertSee('QR Code belum di-scan');
        $response->assertSee('name="table_id"', false);
        $response->assertSee('Ekimochi Senayan City');
        $response->assertSee('Meja 01');
    }

    // ---------------------------------------------------------------------
    // Pembuatan order
    // ---------------------------------------------------------------------

    public function test_dine_in_dengan_scan_qr_membuat_order_di_meja(): void
    {
        $response = $this->isiKeranjang()->actingAs($this->user)->post('/checkout', $this->dataPelanggan([
            'order_type' => 'dine_in',
            'qr_token' => $this->table->qr_token,
        ]));

        $order = Order::latest('id')->firstOrFail();

        $response->assertRedirect(route('payment.create', $order));
        $response->assertSessionHasNoErrors();

        $this->assertSame('dine_in', $order->order_type);
        $this->assertSame($this->outlet->id, (int) $order->outlet_id);
        $this->assertSame($this->table->id, (int) $order->outlet_table_id);
        $this->assertSame('0.00', (string) $order->shipping_cost);
        $this->assertNull($order->courier_id);
        $this->assertNull($order->shipping_address);
        $this->assertNull($order->delivery_distance);
        $this->assertSame('20000.00', (string) $order->total_amount);

        // Estimasi siap = 15 menit (dine in) + 2 menit per item.
        $this->assertTrue(
            $order->estimated_ready_time->between(now()->addMinutes(18), now()->addMinutes(20)),
            'Estimasi siap dine in harus 19 menit dari sekarang, dapat: ' . $order->estimated_ready_time
        );

        // Keranjang dikosongkan dan stok berkurang.
        $this->assertNull(session('cart'));
        $this->assertSame(48, $this->product->fresh()->stock);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);
    }

    public function test_dine_in_tanpa_qr_bisa_pilih_meja_manual(): void
    {
        $response = $this->isiKeranjang()->actingAs($this->user)->post('/checkout', $this->dataPelanggan([
            'order_type' => 'dine_in',
            'table_id' => $this->table->id,
        ]));

        $response->assertSessionHasNoErrors();
        $order = Order::latest('id')->firstOrFail();

        $response->assertRedirect(route('payment.create', $order));
        $this->assertSame('dine_in', $order->order_type);
        $this->assertSame($this->outlet->id, (int) $order->outlet_id);
        $this->assertSame($this->table->id, (int) $order->outlet_table_id);
        $this->assertSame('0.00', (string) $order->shipping_cost);
    }

    public function test_dine_in_tanpa_qr_dan_tanpa_meja_ditolak(): void
    {
        $response = $this->isiKeranjang()->actingAs($this->user)->post('/checkout', $this->dataPelanggan([
            'order_type' => 'dine_in',
        ]));

        $response->assertSessionHasErrors('table_id');
        $this->assertSame(0, Order::count());
    }

    public function test_dine_in_meja_tidak_aktif_ditolak(): void
    {
        $this->table->update(['is_active' => false]);

        $response = $this->isiKeranjang()->actingAs($this->user)->post('/checkout', $this->dataPelanggan([
            'order_type' => 'dine_in',
            'table_id' => $this->table->id,
        ]));

        $response->assertSessionHasErrors('table_id');
        $this->assertSame(0, Order::count());
    }

    public function test_take_away_membuat_order_di_outlet_pilihan(): void
    {
        $response = $this->isiKeranjang()->actingAs($this->user)->post('/checkout', $this->dataPelanggan([
            'order_type' => 'take_away',
            'outlet_id' => $this->outlet->id,
            'notes' => 'Ambil sebelum jam 12',
        ]));

        $response->assertSessionHasNoErrors();
        $order = Order::latest('id')->firstOrFail();

        $response->assertRedirect(route('payment.create', $order));
        $this->assertSame('take_away', $order->order_type);
        $this->assertSame($this->outlet->id, (int) $order->outlet_id);
        $this->assertNull($order->outlet_table_id);
        $this->assertNull($order->courier_id);
        $this->assertNull($order->shipping_address);
        $this->assertSame('0.00', (string) $order->shipping_cost);
        $this->assertSame('20000.00', (string) $order->total_amount);
        $this->assertSame('Ambil sebelum jam 12', $order->notes);

        // Estimasi siap = 20 menit (take away) + 2 menit per item.
        $this->assertTrue(
            $order->estimated_ready_time->between(now()->addMinutes(23), now()->addMinutes(25)),
            'Estimasi siap take away harus 24 menit dari sekarang, dapat: ' . $order->estimated_ready_time
        );
    }

    public function test_take_away_wajib_pilih_outlet(): void
    {
        $response = $this->isiKeranjang()->actingAs($this->user)->post('/checkout', $this->dataPelanggan([
            'order_type' => 'take_away',
        ]));

        $response->assertSessionHasErrors('outlet_id');
        $this->assertSame(0, Order::count());
    }

    public function test_take_away_menolak_outlet_tidak_aktif(): void
    {
        $this->outlet->update(['is_active' => false]);

        $response = $this->isiKeranjang()->actingAs($this->user)->post('/checkout', $this->dataPelanggan([
            'order_type' => 'take_away',
            'outlet_id' => $this->outlet->id,
        ]));

        $response->assertSessionHasErrors('outlet_id');
        $this->assertSame(0, Order::count());
    }

    public function test_delivery_tetap_menghitung_ongkir_dari_jarak(): void
    {
        $response = $this->isiKeranjang()->actingAs($this->user)->post('/checkout', $this->dataPelanggan([
            'order_type' => 'delivery',
            'courier_id' => $this->courier->id,
            'shipping_address' => 'Jl. Asia Afrika No. 8, Jakarta',
        ]));

        $response->assertSessionHasNoErrors();
        $order = Order::latest('id')->firstOrFail();

        // Fallback tanpa koordinat: 5 km x Rp 2.000 + biaya dasar Rp 20.000.
        $this->assertSame('delivery', $order->order_type);
        $this->assertSame($this->courier->id, (int) $order->courier_id);
        $this->assertSame('30000.00', (string) $order->shipping_cost);
        $this->assertSame('50000.00', (string) $order->total_amount);
        $this->assertSame('5.00', (string) $order->delivery_distance);

        // Estimasi siap = 30 menit (delivery) + 2 menit per item.
        $this->assertTrue(
            $order->estimated_ready_time->between(now()->addMinutes(33), now()->addMinutes(35)),
            'Estimasi siap delivery harus 34 menit dari sekarang, dapat: ' . $order->estimated_ready_time
        );
    }

    /**
     * Apakah $node berada di dalam salah satu dari $leluhur (transitif)?
     */
    private function beradaDiDalam(\DOMNode $node, \DOMNode $leluhur): bool
    {
        for ($parent = $node->parentNode; $parent !== null; $parent = $parent->parentNode) {
            if ($parent === $leluhur) {
                return true;
            }
        }

        return false;
    }
}
