<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\StudentController;

$request = Request::create('/peserta', 'GET', ['search' => 'Budi']);
$controller = new StudentController();
$response = $controller->index($request);
$data = $response->getData();
echo 'count=' . $data['students']->count() . PHP_EOL;
echo 'search=' . $data['search'] . PHP_EOL;
echo 'status=' . $data['status'] . PHP_EOL;
