<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; text-align: center; color: #17202a; }
        .box { border: 5px double #154360; padding: 42px; }
        h1 { color: #154360; letter-spacing: 1px; }
        .name { font-size: 28px; font-weight: bold; margin: 24px 0; }
    </style>
</head>
<body>
    <div class="box">
        <h1>SERTIFIKAT KOMPETENSI</h1>
        <p>Nomor: {{ $certificateNumber }}</p>
        <p>Diberikan kepada:</p>
        <div class="name">{{ $student->name }}</div>
        <p>{{ $statement }}</p>
        <p>Skema: Pemrogram Junior</p>
        <p>Tanggal Uji: {{ $student->test_date->format('d/m/Y') }}</p>
    </div>
</body>
</html>
