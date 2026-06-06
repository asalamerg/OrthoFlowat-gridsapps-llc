<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Language;

try {
    $locales = Language::getActiveLanguagesCode();
    print_r($locales);
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
