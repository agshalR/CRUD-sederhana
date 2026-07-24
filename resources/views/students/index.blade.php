@extends('layouts.app')

@section('title', 'Data Peserta')

@section('content')
<section class="panel-top">
    <div>
        <p>Kelola peserta, cari berdasarkan nama, email, telepon, dan bahasa pemrograman.</p>
    </div>
    <div class="actions actions-end">
        <a class="button" href="{{ route('peserta.create') }}">Tambah Peserta</a>
        <a class="button secondary" href="{{ route('peserta.export', request()->only(['search', 'status'])) }}">Export PDF</a>
    </div>
</section>
<section class="panel card">
    <form method="get" action="{{ route('peserta.index') }}" class="form-grid">
        <label>
            Cari peserta
            <input type="search" name="search" value="{{ old('search', $search) }}" placeholder="Cari nama, email, telepon, atau bahasa">
        </label>
        <label>
            Status
            <select name="status">
                <option value="">Semua Status</option>
                @foreach (['registered' => 'Terdaftar', 'tested' => 'Sudah Uji', 'passed' => 'Kompeten', 'failed' => 'Belum Kompeten'] as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <div class="form-actions">
            <button class="button" type="submit">Filter</button>
            <a class="button secondary" href="{{ route('peserta.index') }}">Reset</a>
        </div>
    </form>
</section>
<section class="panel card table-card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
    @forelse ($students as $student)
        <tr>
            <td class="name-cell">
                <div class="avatar-name">
                    @if ($student->avatar)
                        <img src="{{ asset('storage/' . $student->avatar) }}" alt="Avatar {{ $student->name }}" class="avatar-sm">
                    @else
                        @php
                            $initials = collect(explode(' ', $student->name))
                                ->filter()
                                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                ->take(2)
                                ->implode('');
                        @endphp
                        <span class="avatar-fallback">{{ $initials }}</span>
                    @endif
                    <div>
                        <strong>{{ $student->name }}</strong>
                        <div class="text-muted">{{ $student->education }}</div>
                    </div>
                </div>
            </td>
            <td>
                <div>{{ $student->email }}</div>
                <div class="text-muted">{{ $student->phone }}</div>
            </td>
            <td>{{ $student->test_date->format('d/m/Y') }}</td>
            <td><span class="status-badge status-{{ $student->status }}">{{ $student->status_label }}</span></td>
            <td class="actions">
                <a class="button" href="{{ route('peserta.show', $student) }}">Detail</a>
                <a class="button secondary" href="{{ route('peserta.edit', $student) }}">Edit</a>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">Belum ada data peserta.</td></tr>
    @endforelse
    </tbody>
</table>
<p>{{ $students->links() }}</p>
@endsection
