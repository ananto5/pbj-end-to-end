<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
echo 'DB_CONNECTION: ' . ($_ENV['DB_CONNECTION'] ?? 'NOT SET') . PHP_EOL;
echo 'DB_DATABASE: ' . ($_ENV['DB_DATABASE'] ?? 'NOT SET') . PHP_EOL;
