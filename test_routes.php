<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$router = app('router');

// Get all routes
$routes = $router->getRoutes();

echo "Checking for dashboard routes:\n";
echo "================================\n";

foreach ($routes as $route) {
    if (strpos($route->getName() ?? '', 'dashboard') !== false) {
        echo "Route Name: " . ($route->getName() ?? 'unnamed') . "\n";
        echo "URI: " . $route->uri . "\n";
        echo "Methods: " . implode(', ', $route->methods) . "\n";
        echo "---\n";
    }
}

// Test route generation
try {
    echo "\nTesting route generation:\n";
    echo "================================\n";
    echo "route('owner.dashboard'): " . route('owner.dashboard') . "\n";
    echo "route('admin.dashboard'): " . route('admin.dashboard') . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
