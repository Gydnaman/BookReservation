<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

DB::unprepared(file_get_contents('database/50_mock_books.sql'));
echo "Successfully imported 50 mock books!\n";
