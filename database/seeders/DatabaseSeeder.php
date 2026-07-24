<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Student::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'phone' => '081234567890',
            'address' => 'Jakarta Selatan',
            'education' => 'SMK RPL',
            'programming_language' => 'PHP Laravel',
            'status' => 'passed',
            'score' => 88,
            'test_date' => '2026-07-24',
        ]);

        Student::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.test',
            'phone' => '082112223333',
            'address' => 'Depok',
            'education' => 'D3 Teknik Informatika',
            'programming_language' => 'JavaScript',
            'status' => 'registered',
            'score' => null,
            'test_date' => '2026-07-25',
        ]);
    }
}
