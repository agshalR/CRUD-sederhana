@extends('layouts.app')

@section('title', 'Pendaftaran Peserta')

@section('content')
<section class="panel">
    <h2>Form Pendaftaran Peserta</h2>
    <form method="post" action="{{ route('peserta.store') }}" enctype="multipart/form-data">
        @csrf
        @include('students.form')
    </form>
</section>
@endsection
