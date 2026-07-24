@extends('layouts.app')

@section('title', 'Jadwal Ujian')

@section('content')
<section class="page-title">
    <div>
        <h2>Jadwal Ujian</h2>
        <p>Kelola dan lihat jadwal ujian peserta, termasuk sesi hari ini, yang sudah lewat, dan sesi mendatang.</p>
    </div>
    <div class="actions actions-end">
        <a class="button" href="{{ route('peserta.create') }}">Tambah Peserta Baru</a>
        <a class="button secondary" href="{{ route('peserta.index') }}">Lihat Semua Peserta</a>
    </div>
</section>

<section class="panel card">
    <form method="get" action="{{ route('jadwal') }}" class="form-grid">
        <label>
            Cari peserta
            <input type="search" name="search" value="{{ old('search', $search) }}" placeholder="Cari nama, email, telepon, atau bahasa">
        </label>
        <label>
            Filter jadwal
            <select name="filter">
                <option value="upcoming" @selected($filter === 'upcoming')>Akan Datang</option>
                <option value="today" @selected($filter === 'today')>Hari Ini</option>
                <option value="past" @selected($filter === 'past')>Selesai</option>
            </select>
        </label>
        <div class="form-actions">
            <button class="button" type="submit">Terapkan</button>
            <a class="button secondary" href="{{ route('jadwal') }}">Reset</a>
        </div>
    </form>
</section>

<section class="panel card table-card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal Ujian</th>
                    <th>Nama Peserta</th>
                    <th>Bahasa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->test_date->format('d/m/Y') }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->programming_language }}</td>
                        <td><span class="badge {{ $student->status }}">{{ $student->status_label }}</span></td>
                        <td class="actions">
                            <a class="button" href="{{ route('peserta.show', $student) }}">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Tidak ada jadwal ujian untuk filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p>{{ $students->links() }}</p>
</section>
@endsection
