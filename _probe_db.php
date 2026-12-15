<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "outlets: ".\App\Models\Outlet::count().PHP_EOL;
foreach(\App\Models\Outlet::all() as $o){ echo " - {$o->id} {$o->name} active={$o->is_active} lat={$o->latitude} lng={$o->longitude}\n"; }
echo "tables: ".\App\Models\OutletTable::count().PHP_EOL;
foreach(\App\Models\OutletTable::limit(10)->get() as $t){ echo " - {$t->id} outlet={$t->outlet_id} {$t->table_number} token={$t->qr_token} active={$t->is_active}\n"; }
echo "couriers: ".\App\Models\ShippingCourier::count().PHP_EOL;
foreach(\App\Models\ShippingCourier::all() as $x){ echo " - {$x->id} {$x->name} base={$x->base_fee} perkm={$x->per_km} active={$x->is_active}\n"; }
echo "products: ".\App\Models\Product::count().PHP_EOL;
echo "orders: ".\App\Models\Order::count().PHP_EOL;
foreach(\App\Models\Order::latest()->limit(8)->get() as $o){ echo " - {$o->order_number} type={$o->order_type} status={$o->status} total={$o->total_amount} outlet={$o->outlet_id} table={$o->outlet_table_id}\n"; }
