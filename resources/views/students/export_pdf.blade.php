<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #17202a; }
        .header { text-align: center; margin-bottom: 24px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; font-size: 12px; }
        th { background: #f0f0f0; }
        .small { font-size: 10px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Daftar Peserta Uji Kompetensi</h1>
        @if($search)
            <p>Filter pencarian: {{ $search }}</p>
        @endif
        @if($status)
            <p>Status: {{ $status }}</p>
        @endif
    </div>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>WhatsApp</th>
                <th>Pendidikan</th>
                <th>Bahasa</th>
                <th>Status</th>
                <th>Nilai</th>
                <th>Tanggal Uji</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->education }}</td>
                    <td>{{ $student->programming_language }}</td>
                    <td>{{ $student->status_label }}</td>
                    <td>{{ $student->score ?? '-' }}</td>
                    <td>{{ optional($student->test_date)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p class="small">Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
</body>
</html>
