@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div>
        <h2>Selamat datang di aplikasi pendaftaran Uji Kompetensi Pemrogram Junior</h2>
        <p>Kelola peserta, jadwal ujian, nilai, dan cetak sertifikat kompetensi secara mudah dalam satu dashboard sederhana.</p>
    </div>
    <div class="actions actions-start">
        <a class="button" href="{{ route('peserta.create') }}">Daftar Peserta Baru</a>
        <a class="button secondary" href="{{ route('peserta.index') }}">Lihat Semua Peserta</a>
    </div>
</section>
<section class="grid">
    <div class="metric"><span>Total Peserta</span><strong>{{ $totalStudents }}</strong></div>
    <div class="metric"><span>Peserta Kompeten</span><strong>{{ $passedStudents }}</strong></div>
</section>
@endsection
