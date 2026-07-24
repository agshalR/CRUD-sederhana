<?php

namespace App\Services;

use App\Models\Student;

class CertificateService
{
    public function numberFor(Student $student): string
    {
        $date = optional($student->test_date)->format('Ymd') ?? now()->format('Ymd');
        return sprintf('BNSP-JP/%s/%04d', $date, $student->id);
    }

    public function competencyStatement(Student $student): string
    {
        if ($student->status === 'passed') {
            return 'Peserta dinyatakan kompeten pada skema Pemrogram Junior.';
        }

        return 'Peserta masih dalam proses penilaian atau belum dinyatakan kompeten.';
    }
}
