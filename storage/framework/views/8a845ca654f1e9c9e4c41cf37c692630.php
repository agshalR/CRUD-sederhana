<?php $__env->startSection('title', 'Data Peserta'); ?>

<?php $__env->startSection('content'); ?>
<section class="panel-top">
    <div>
        <p>Kelola peserta, cari berdasarkan nama, email, telepon, dan bahasa pemrograman.</p>
    </div>
    <div class="actions actions-end">
        <a class="button" href="<?php echo e(route('peserta.create')); ?>">Tambah Peserta</a>
        <a class="button secondary" href="<?php echo e(route('peserta.export', request()->only(['search', 'status']))); ?>">Export PDF</a>
    </div>
</section>
<section class="panel card">
    <form method="get" action="<?php echo e(route('peserta.index')); ?>" class="form-grid">
        <label>
            Cari peserta
            <input type="search" name="search" value="<?php echo e(old('search', $search)); ?>" placeholder="Cari nama, email, telepon, atau bahasa">
        </label>
        <label>
            Status
            <select name="status">
                <option value="">Semua Status</option>
                <?php $__currentLoopData = ['registered' => 'Terdaftar', 'tested' => 'Sudah Uji', 'passed' => 'Kompeten', 'failed' => 'Belum Kompeten']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if($status === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <div class="form-actions">
            <button class="button" type="submit">Filter</button>
            <a class="button secondary" href="<?php echo e(route('peserta.index')); ?>">Reset</a>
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
    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td class="name-cell">
                <div class="avatar-name">
                    <?php if($student->avatar): ?>
                        <img src="<?php echo e(asset('storage/' . $student->avatar)); ?>" alt="Avatar <?php echo e($student->name); ?>" class="avatar-sm">
                    <?php else: ?>
                        <?php
                            $initials = collect(explode(' ', $student->name))
                                ->filter()
                                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                                ->take(2)
                                ->implode('');
                        ?>
                        <span class="avatar-fallback"><?php echo e($initials); ?></span>
                    <?php endif; ?>
                    <div>
                        <strong><?php echo e($student->name); ?></strong>
                        <div class="text-muted"><?php echo e($student->education); ?></div>
                    </div>
                </div>
            </td>
            <td>
                <div><?php echo e($student->email); ?></div>
                <div class="text-muted"><?php echo e($student->phone); ?></div>
            </td>
            <td><?php echo e($student->test_date->format('d/m/Y')); ?></td>
            <td><span class="status-badge status-<?php echo e($student->status); ?>"><?php echo e($student->status_label); ?></span></td>
            <td class="actions">
                <a class="button" href="<?php echo e(route('peserta.show', $student)); ?>">Detail</a>
                <a class="button secondary" href="<?php echo e(route('peserta.edit', $student)); ?>">Edit</a>
            </td>
        </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5">Belum ada data peserta.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<p><?php echo e($students->links()); ?></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bnsp\junior-programmer-app\resources\views/students/index.blade.php ENDPATH**/ ?>