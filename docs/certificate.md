Certificate module — Dokumentasi singkat

Tujuan
- Menjelaskan `CertificateController` dan `CertificateService` beserta contoh penggunaan route dan view.

Ringkasan
- `CertificateController` (app/Http/Controllers/CertificateController.php)
  - Mengelola tampilan dan pengunduhan sertifikat peserta.
  - Menggunakan dependency injection untuk `CertificateService`.
  - Menghasilkan view HTML untuk tampilan dan PDF (melalui DomPDF).

- `CertificateService` (app/Services/CertificateService.php)
  - Mengenkapsulasi logika pembuatan nomor sertifikat dan pernyataan kompetensi.

Controller: API surface
- __Constructor__
  - `public function __construct(private readonly CertificateService $certificateService)`
  - Memastikan service tersedia melalui Laravel service container.

- __show(Student $student): View__
  - View: `resources/views/certificates/show.blade.php`
  - Variabel yang tersedia di view:
    - `student` : instance `App\Models\Student`
    - `certificateNumber` : string, hasil `CertificateService::numberFor($student)`
    - `statement` : string, hasil `CertificateService::competencyStatement($student)`
  - Tujuan: menampilkan halaman preview sertifikat di browser.

- __downloadPdf(Student $student): Response__
  - Menggunakan `Barryvdh\DomPDF\Facade\Pdf::loadView('certificates.pdf', $data)` lalu `download()`.
  - View untuk PDF: `resources/views/certificates/pdf.blade.php` (usahakan CSS minimal dan inline agar DomPDF merender konsisten).
  - Mengembalikan file bernama `sertifikat-{id}.pdf`.

Service: fungsionalitas
- `numberFor(Student $student): string`
  - Format default: `BNSP-JP/YYYYMMDD/####` (tanggal uji + id peserta).
  - Jika butuh menambahkan kode skema atau lokasi, ubah fungsi ini.

- `competencyStatement(Student $student): string`
  - Mengembalikan pernyataan berbasis `status` peserta (mis. `passed` → "kompeten").

Routes (contoh)
- Tambahkan ke `routes/web.php` jika belum ada:

```php
use App\Http\Controllers\CertificateController;

Route::get('/sertifikat/{student}', [CertificateController::class, 'show'])->name('certificates.show');
Route::get('/sertifikat/{student}/pdf', [CertificateController::class, 'downloadPdf'])->name('certificates.pdf');
```

Contoh penggunaan di Blade
- Tombol lihat sertifikat (detail page):

```blade
<a class="button" href="{{ route('certificates.show', $student) }}">Lihat Sertifikat</a>
```

- Tombol unduh PDF:

```blade
<a class="button" href="{{ route('certificates.pdf', $student) }}">Cetak PDF</a>
```

Catatan teknis & testing
- Pastikan `barryvdh/laravel-dompdf` terpasang dan kompatibel dengan versi Laravel/PHP di proyek.
- `CertificateController` memakai constructor property promotion dan `readonly` — memerlukan PHP 8.1+.
- Untuk automated tests, buat feature test yang memanggil route `certificates.pdf` dan periksa header `content-disposition` serta status 200.

Kustomisasi yang disarankan
- Tambahkan opsi template (mis. bahasa atau layout) pada `downloadPdf` bila perlu.
- Pindahkan format nomor sertifikat ke config jika akan berubah sering.

Catatan singkat pengembang
- Simpan view `certificates/pdf.blade.php` sebersih mungkin: hindari font eksternal dan script JS, gunakan CSS inline sederhana untuk kompatibilitas DomPDF.

--
Dokumentasi dibuat otomatis oleh asisten. Untuk tambahan contoh output PDF atau test case, minta saja.