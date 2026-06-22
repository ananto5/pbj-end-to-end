<?php
// Fix config/database.php to use SQLite
$configFile = __DIR__ . '/config/database.php';
$content = file_get_contents($configFile);

// Replace sqlite database path
$content = str_replace(
    "'database' => env('DB_DATABASE', database_path('database.sqlite')),",
    "'database' => '/var/www/html/database/database.sqlite',",
    $content
);

// Also fix default connection
$content = str_replace(
    "'default' => 'sqlite',",
    "'default' => 'sqlite',",
    $content
);

file_put_contents($configFile, $content);
echo "Config fixed!\n";

// Clear caches
array_map('unlink', glob(__DIR__ . '/bootstrap/cache/*.php'));
opcache_reset();

// Test
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo 'DB default: ' . config('database.default') . PHP_EOL;
echo 'DB driver: ' . config('database.connections.sqlite.driver') . PHP_EOL;
echo 'DB database: ' . config('database.connections.sqlite.database') . PHP_EOL;

try {
    $count = \App\Models\ProcurementPackage::count();
    echo "ProcurementPackage count: $count\n";
    echo "SUCCESS! Database connection works!\n";
} catch(\Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
