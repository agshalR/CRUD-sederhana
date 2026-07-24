@extends('layouts.app')

@section('title', 'Sertifikat')

@section('content')
<section class="panel">
    <h2>Sertifikat Kompetensi</h2>
    <p><strong>Nomor:</strong> {{ $certificateNumber }}</p>
    <p>Diberikan kepada <strong>{{ $student->name }}</strong>.</p>
    <p>{{ $statement }}</p>
    <p><strong>Tanggal Uji:</strong> {{ $student->test_date->format('d/m/Y') }}</p>
    <a class="button" href="{{ route('certificates.pdf', $student) }}">Cetak PDF</a>
</section>
@endsection
