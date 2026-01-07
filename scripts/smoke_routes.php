<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Routing\UrlGenerator;

$http = $app->make(Illuminate\Contracts\Http\Kernel::class);

$paths = ['/', '/appointments', '/invoices', '/dashboard'];
foreach ($paths as $path) {
    $request = Request::create($path, 'GET');
    try {
        $response = $http->handle($request);
        echo "{$path} -> {$response->getStatusCode()}\n";
        $http->terminate($request, $response);
    } catch (Throwable $e) {
        echo "{$path} -> ERROR: " . get_class($e) . ' ' . $e->getMessage() . "\n";
    }
}
