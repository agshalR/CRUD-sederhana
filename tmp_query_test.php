<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Str;
use App\Models\Student;

$search = Str::of('Budi')->trim();
$query = Student::query();
if ($search = $search->trim()) {
    $query->where(function ($query) use ($search) {
        $query->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%")
            ->orWhere('programming_language', 'like', "%{$search}%");
    });
}

echo $query->toSql() . PHP_EOL;
var_dump($query->getBindings());
echo $query->count() . PHP_EOL;
