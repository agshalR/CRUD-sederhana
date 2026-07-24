@extends('layouts.app')

@section('title', 'Edit Peserta')

@section('content')
<section class="panel">
    <h2>Edit Data Peserta</h2>
    <form method="post" action="{{ route('peserta.update', $student) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('students.form')
    </form>
</section>
@endsection
