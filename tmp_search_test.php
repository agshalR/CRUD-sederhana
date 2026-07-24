<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;

$request = Request::create('/peserta', 'GET', ['search' => 'Budi']);
$controller = new StudentController();
$response = $controller->index($request);

if (method_exists($response, 'getData')) {
    $data = $response->getData();
    echo 'students count: ' . $data['students']->count() . "\n";
}
