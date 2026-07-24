<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\CertificateService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function __construct(private readonly CertificateService $certificateService)
    {
    }

    public function show(Student $student): View
    {
        return view('certificates.show', [
            'student' => $student,
            'certificateNumber' => $this->certificateService->numberFor($student),
            'statement' => $this->certificateService->competencyStatement($student),
        ]);
    }

    public function downloadPdf(Student $student): Response
    {
        $pdf = Pdf::loadView('certificates.pdf', [
            'student' => $student,
            'certificateNumber' => $this->certificateService->numberFor($student),
            'statement' => $this->certificateService->competencyStatement($student),
        ]);

        return $pdf->download('sertifikat-'.$student->id.'.pdf');
    }
}
