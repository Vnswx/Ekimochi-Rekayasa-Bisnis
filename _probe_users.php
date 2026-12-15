<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach(\App\Models\User::limit(20)->get() as $u){ echo "{$u->id} | {$u->email} | {$u->name} | role=".($u->role ?? '-')."\n"; }
