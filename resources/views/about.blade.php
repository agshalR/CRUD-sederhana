@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
<section class="hero">
    <div>
        <h2>Informasi Aplikasi Uji Kompetensi Pemrogram Junior</h2>
        <p>Aplikasi ini dirancang untuk mempermudah pengelolaan peserta, hasil ujian, dan pembuatan sertifikat kompetensi secara profesional.</p>
    </div>
</section>
<section class="panel card">
    <div class="section-title">
        <div>
            <h2>Apa yang ada di dalam aplikasi ini?</h2>
            <p class="section-subtitle">Teknologi dan fitur utama yang digunakan.</p>
        </div>
    </div>
    <ul class="feature-list">
        <li>PHP 8.2 dengan Laravel 11 sebagai framework aplikasi.</li>
        <li>Database MySQL untuk menyimpan data peserta dan hasil uji.</li>
        <li>Template Blade dan UI sederhana yang cepat diakses.</li>
        <li>Fungsi ekspor PDF melalui DomPDF untuk laporan dan cetak sertifikat.</li>
    </ul>
</section>
@endsection
