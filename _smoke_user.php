<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$u = \App\Models\User::firstOrNew(['email'=>'smoke.checkout@example.test']);
$u->name = 'Smoke Checkout';
$u->password = \Illuminate\Support\Facades\Hash::make(getenv('SMOKE_PW'));
$u->role = 'user';
$u->save();
echo "user id: {$u->id}\n";
$p = \App\Models\Product::where('status','active')->where('stock','>',5)->first();
echo "product: {$p->id} {$p->name} price={$p->price} stock={$p->stock}\n";
