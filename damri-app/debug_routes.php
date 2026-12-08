<?php

use Illuminate\Support\Facades\Route;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$routes = Route::getRoutes();

echo "Checking Routes:\n";
foreach ($routes as $route) {
    if (str_contains($route->uri(), 'passenger')) {
        echo "URI: " . $route->uri() . "\n";
        echo "Middleware: " . implode(', ', $route->middleware()) . "\n";
        echo "Handler: " . $route->getActionName() . "\n\n";
    }
}
