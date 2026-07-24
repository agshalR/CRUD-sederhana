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
        <?php if($search): ?>
            <p>Filter pencarian: <?php echo e($search); ?></p>
        <?php endif; ?>
        <?php if($status): ?>
            <p>Status: <?php echo e($status); ?></p>
        <?php endif; ?>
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
            <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($student->name); ?></td>
                    <td><?php echo e($student->email); ?></td>
                    <td><?php echo e($student->phone); ?></td>
                    <td><?php echo e($student->education); ?></td>
                    <td><?php echo e($student->programming_language); ?></td>
                    <td><?php echo e($student->status_label); ?></td>
                    <td><?php echo e($student->score ?? '-'); ?></td>
                    <td><?php echo e(optional($student->test_date)->format('d/m/Y')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <p class="small">Dicetak pada <?php echo e(now()->format('d/m/Y H:i')); ?></p>
</body>
</html>
<?php /**PATH D:\bnsp\junior-programmer-app\resources\views/students/export_pdf.blade.php ENDPATH**/ ?>