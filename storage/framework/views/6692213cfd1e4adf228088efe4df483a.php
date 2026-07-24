<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Uji Kompetensi Pemrogram Junior'); ?></title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #0f172a;
            background: #eef2ff;
        }

        * { box-sizing: border-box; }

        body { margin: 0; min-height: 100vh; background: linear-gradient(180deg, #eef2ff 0%, #f8fafc 100%); }
        header { background: #1d4ed8; color: #fff; padding: 24px 8%; box-shadow: 0 24px 48px rgba(30, 64, 175, 0.18); }
        header h1 { margin: 0; font-size: 28px; letter-spacing: -0.03em; }
        nav { display: flex; flex-wrap: wrap; gap: 18px; margin-top: 14px; }
        nav a { color: rgba(255,255,255,0.92); text-decoration: none; font-weight: 600; transition: color 0.2s ease; }
        nav a:hover { color: #f8fafc; }

        main { width: min(1180px, 92%); margin: 24px auto 32px auto; padding-bottom: 24px; }
        .panel-top { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; padding: 24px 28px; background: #ffffff; border: 1px solid #dbeafe; border-radius: 24px; box-shadow: 0 24px 54px rgba(15, 23, 42, 0.08); }
        .panel-top p { margin: 0; color: #475569; font-size: 0.98rem; }
        .page-title h2 { margin: 0; font-size: 28px; letter-spacing: -0.03em; }
        .page-title p { color: #475569; margin: 0; }

        .panel { background: #ffffff; border: 1px solid #dbeafe; border-radius: 24px; box-shadow: 0 24px 54px rgba(15, 23, 42, 0.08); padding: 28px; margin-bottom: 24px; }
        .card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; box-shadow: 0 12px 24px rgba(15, 23, 42, 0.06); }
        .hero { display: grid; gap: 24px; padding: 36px; background: linear-gradient(135deg, rgba(59,130,246,0.12), rgba(99,102,241,0.08)); border: 1px solid rgba(59,130,246,0.16); border-radius: 26px; margin-bottom: 22px; }
        .hero h2 { margin: 0; font-size: clamp(2.2rem, 2.8vw, 3.6rem); line-height: 1.02; color: #1e40af; }
        .hero p { margin: 0; font-size: 1rem; color: #334155; max-width: 720px; }
        .page-title { display: grid; gap: 12px; margin-bottom: 20px; }
        .page-title h2 { font-size: 2rem; margin: 0; }
        .page-title p { margin: 0; color: #475569; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .actions-end { justify-content: flex-end; }
        .actions-start { justify-content: flex-start; }
        .actions-gap-top { margin-top: 20px; }
        .form-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; align-items:end; }
        .form-actions { display:flex; gap: 10px; flex-wrap: wrap; align-items:center; padding-top: 4px; }
        .table-wrap { overflow-x:auto; border-radius: 20px; }
        .table-card { padding: 0; }
        .table-wrap table { width: 100%; border-spacing: 0; }
        .table-wrap th, .table-wrap td { white-space: nowrap; }
        .status-badge { display: inline-flex; padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; }
        .status-registered { background: #dbeafe; color: #1d4ed8; }
        .status-tested { background: #fef3c7; color: #ca8a04; }
        .status-passed { background: #d1fae5; color: #15803d; }
        .status-failed { background: #fee2e2; color: #b91c1c; }
        .avatar-name { display: flex; align-items: center; gap: 0.75rem; }
        .avatar-sm, .avatar-fallback { width: 40px; height: 40px; border-radius: 50%; flex-shrink: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.9rem; font-weight: 700; color: #fff; background: #93c5fd; }
        .avatar-sm { object-fit: cover; }
        .avatar-fallback { background: linear-gradient(135deg, #2563eb, #3b82f6); }
        .avatar-preview-wrapper { margin-bottom: 0.75rem; }
        .avatar-preview { width: 72px; height: 72px; border-radius: 50%; object-fit: cover; border: 1px solid #cbd5e1; }
        .avatar-input-wrapper { display: inline-flex; align-items: center; justify-content: center; }
        .text-muted { color: #64748b; font-size: 0.95rem; }
        .section-title { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
        .section-title h2 { margin: 0; font-size: 1.75rem; }
        .section-subtitle { color: #475569; margin: 8px 0 0; }
        .feature-list { list-style: none; padding: 0; margin: 0; display: grid; gap: 12px; }
        .feature-list li { padding: 16px 18px; background: #f8fafc; border: 1px solid #dbeafe; border-radius: 16px; }

        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
        .metric { padding: 22px; background: #eff6ff; border-radius: 18px; }
        .metric strong { display: block; font-size: 34px; color: #1e3a8a; }

        table { width: 100%; border-collapse: collapse; overflow: hidden; }
        thead { background: linear-gradient(90deg, #3b82f6, #2563eb); }
        th, td { padding: 16px 18px; text-align: left; }
        th { color: #f8fafc; font-weight: 700; font-size: 14px; letter-spacing: 0.01em; }
        tbody tr { border-bottom: 1px solid #e2e8f0; }
        tbody tr:last-child { border-bottom: none; }
        tbody td { color: #334155; font-size: 14px; }
        tbody tr:hover { background: #f8fafc; }

        label { display: block; font-weight: 700; color: #0f172a; margin-bottom: 10px; }
        input, select, textarea { width: 100%; padding: 14px 16px; border: 1px solid #cbd5e1; border-radius: 14px; background: #f8fafc; color: #0f172a; font-size: 14px; outline: none; transition: border-color 0.2s ease, box-shadow 0.2s ease; }
        input:focus, select:focus, textarea:focus { border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59,130,246,0.15); }
        textarea { resize: vertical; }

        .button, button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: none; border-radius: 14px; padding: 12px 18px; font-weight: 700; text-decoration: none; cursor: pointer; transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .button:hover, button:hover { transform: translateY(-1px); }
        .button { background: #2563eb; color: #fff; box-shadow: 0 12px 24px rgba(37, 99, 235, 0.18); }
        .button.secondary { background: #64748b; box-shadow: 0 12px 24px rgba(100, 116, 139, 0.14); }
        .button.danger, button.danger { background: #dc2626; }

        .actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        .actions-end { justify-content: flex-end; }
        .actions-gap-top { margin-top: 20px; }
        .form-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; align-items:end; }
        .form-actions { display:flex; gap: 10px; flex-wrap: wrap; align-items:center; }
        .table-wrap { overflow-x:auto; }
        .table-card { padding: 0; }
        .text-muted { color: #64748b; font-size: 0.95rem; }
        .form-actions { padding-top: 4px; }

        .success { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 16px 18px; border-radius: 14px; margin-bottom: 20px; }
        .error { color: #b91c1c; font-size: 13px; margin-top: 6px; }

        .badge { display: inline-flex; padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
        .badge.registered { background: #dbeafe; color: #1d4ed8; }
        .badge.tested { background: #fef3c7; color: #f59e0b; }
        .badge.passed { background: #d1fae5; color: #15803d; }
        .badge.failed { background: #fee2e2; color: #b91c1c; }

        @media (max-width: 768px) {
            header { padding: 20px 6%; }
            .page-title { flex-direction: column; align-items: flex-start; }
            nav { gap: 12px; }
            th, td { padding: 14px 12px; }
        }
    </style>
</head>
<body>
    <header>
        <h1>Uji Kompetensi Pemrogram Junior</h1>
        <nav>
            <a href="<?php echo e(route('home')); ?>">Beranda</a>
            <a href="<?php echo e(route('peserta.index')); ?>">Peserta</a>
            <a href="<?php echo e(route('jadwal')); ?>">Jadwal Ujian</a>
            <a href="<?php echo e(route('peserta.create')); ?>">Pendaftaran</a>
            <a href="<?php echo e(route('about')); ?>">Tentang</a>
            <a href="<?php echo e(route('contact')); ?>">Kontak</a>
        </nav>
    </header>
    <main>
        <?php if(session('success')): ?>
            <p class="success"><?php echo e(session('success')); ?></p>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH D:\bnsp\junior-programmer-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>