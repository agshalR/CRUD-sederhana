<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
$student = App\Models\Student::where('name', 'like', '%Agshal%')->first();
if (!$student) {
    echo "NO_STUDENT\n";
    exit(0);
}
echo "id={$student->id}\n";
echo "name={$student->name}\n";
echo "avatar={$student->avatar}\n";
echo "storage_exists=" . (file_exists(__DIR__ . '/storage/app/public/' . $student->avatar) ? 'yes' : 'no') . "\n";
if ($student->avatar) {
    echo "public_url=http://localhost/junior-programmer-app/public/storage/{$student->avatar}\n";
    echo "asset_url=" . asset('storage/' . $student->avatar) . "\n";
    echo "storage_url=" . Illuminate\Support\Facades\Storage::disk('public')->url($student->avatar) . "\n";
}
