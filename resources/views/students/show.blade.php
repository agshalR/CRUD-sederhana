@extends('layouts.app')

@section('title', 'Detail Peserta')

@section('content')
<div class="page-title">
    <div>
        <h2>{{ $student->name }}</h2>
        <p>Detail lengkap peserta yang terdaftar untuk uji kompetensi.</p>
    </div>
    @if ($student->avatar)
        <div class="meta-avatar">
            <img src="{{ asset('storage/' . $student->avatar) }}" alt="Avatar {{ $student->name }}">
        </div>
    @endif
    <div class="actions actions-end">
        <a class="button secondary" href="{{ route('peserta.index') }}">Kembali</a>
    </div>
</div>
<section class="panel card">
    <div class="grid">
        <div>
            <h3>Informasi Kontak</h3>
            <p><strong>Email</strong><br>{{ $student->email }}</p>
            <p><strong>WhatsApp</strong><br>{{ $student->phone }}</p>
            <p><strong>Alamat</strong><br>{{ $student->address }}</p>
        </div>
        <div>
            <h3>Detail Uji</h3>
            <p><strong>Pendidikan</strong><br>{{ $student->education }}</p>
            <p><strong>Bahasa</strong><br>{{ $student->programming_language }}</p>
            <p><strong>Tanggal Uji</strong><br>{{ $student->test_date->format('d/m/Y') }}</p>
            <p><strong>Status</strong><br><span class="badge {{ $student->status }}">{{ $student->status_label }}</span></p>
            <p><strong>Nilai</strong><br>{{ $student->score ?? '-' }}</p>
        </div>
    </div>
    <div class="actions actions-gap-top">
        <a class="button" href="{{ route('certificates.show', $student) }}">Lihat Sertifikat</a>
        <a class="button secondary" href="{{ route('peserta.edit', $student) }}">Edit</a>
        <form method="post" action="{{ route('peserta.destroy', $student) }}" onsubmit="return confirm('Hapus data peserta ini?')">
            @csrf
            @method('DELETE')
            <button class="danger" type="submit">Hapus</button>
        </form>
    </div>
</section>
@endsection
