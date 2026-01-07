<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// login as user id 1 (must exist)
$user = \App\Models\User::first();
if (! $user) {
    echo "No user found\n";
    exit(1);
}

Auth::login($user);

$http = $app->make(Illuminate\Contracts\Http\Kernel::class);
$paths = ['/dashboard','/appointments','/invoices','/medications'];
foreach ($paths as $path) {
    $request = Request::create($path, 'GET');
    // ensure session has the authenticated user id
    $request->setLaravelSession(app('session')->driver());
    try {
        $response = $http->handle($request);
        echo "{$path} -> {$response->getStatusCode()}\n";
        $http->terminate($request, $response);
    } catch (Throwable $e) {
        echo "{$path} -> ERROR: " . get_class($e) . ' ' . $e->getMessage() . "\n";
    }
}
