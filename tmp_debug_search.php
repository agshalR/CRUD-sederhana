<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;

$request = Request::create('/peserta', 'GET', ['search' => 'Budi']);
var_dump($request->query->all());
var_dump($request->input('search'));
var_dump(method_exists($request, 'string'));
if (method_exists($request, 'string')) {
    $string = $request->string('search');
    var_dump(get_class($string));
    var_dump((string) $string);
    var_dump($string->trim());
    var_dump((string) $string->trim());
}

$controller = new StudentController();
$response = $controller->index($request);
$data = $response->getData();
var_dump($data['search']);
var_dump($data['students']->count());
