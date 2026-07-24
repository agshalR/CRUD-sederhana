<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::query();
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('programming_language', 'like', "%{$search}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        return view('students.index', [
            'students' => $query->latest()->paginate(10)->withQueryString(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function export(Request $request)
    {
        $query = Student::query();
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('programming_language', 'like', "%{$search}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $students = $query->latest()->get();

        $pdf = Pdf::loadView('students.export_pdf', [
            'students' => $students,
            'search' => $search,
            'status' => $status,
        ]);

        return $pdf->download('peserta-export.pdf');
    }

    public function create(): View
    {
        return view('students.create', ['student' => new Student()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Student::create($this->validatedData($request));

        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil disimpan.');
    }

    public function show(Student $student): View
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $student->update($this->validatedData($request));

        return redirect()->route('peserta.show', $student)->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['required', 'string', 'max:255'],
            'education' => ['required', 'string', 'max:80'],
            'programming_language' => ['required', 'string', 'max:80'],
            'status' => ['required', 'in:registered,tested,passed,failed'],
            'score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'test_date' => ['required', 'date'],
        ]);
    }
}
