

<?php $__env->startSection('title', 'Jadwal Ujian'); ?>

<?php $__env->startSection('content'); ?>
<section class="page-title">
    <div>
        <h2>Jadwal Ujian</h2>
        <p>Kelola dan lihat jadwal ujian peserta, termasuk sesi hari ini, yang sudah lewat, dan sesi mendatang.</p>
    </div>
    <div class="actions actions-end">
        <a class="button" href="<?php echo e(route('peserta.create')); ?>">Tambah Peserta Baru</a>
        <a class="button secondary" href="<?php echo e(route('peserta.index')); ?>">Lihat Semua Peserta</a>
    </div>
</section>

<section class="panel card">
    <form method="get" action="<?php echo e(route('jadwal')); ?>" class="form-grid">
        <label>
            Cari peserta
            <input type="search" name="search" value="<?php echo e(old('search', $search)); ?>" placeholder="Cari nama, email, telepon, atau bahasa">
        </label>
        <label>
            Filter jadwal
            <select name="filter">
                <option value="upcoming" <?php if($filter === 'upcoming'): echo 'selected'; endif; ?>>Akan Datang</option>
                <option value="today" <?php if($filter === 'today'): echo 'selected'; endif; ?>>Hari Ini</option>
                <option value="past" <?php if($filter === 'past'): echo 'selected'; endif; ?>>Selesai</option>
            </select>
        </label>
        <div class="form-actions">
            <button class="button" type="submit">Terapkan</button>
            <a class="button secondary" href="<?php echo e(route('jadwal')); ?>">Reset</a>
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
                <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($student->test_date->format('d/m/Y')); ?></td>
                        <td><?php echo e($student->name); ?></td>
                        <td><?php echo e($student->programming_language); ?></td>
                        <td><span class="badge <?php echo e($student->status); ?>"><?php echo e($student->status_label); ?></span></td>
                        <td class="actions">
                            <a class="button" href="<?php echo e(route('peserta.show', $student)); ?>">Detail</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5">Tidak ada jadwal ujian untuk filter ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <p><?php echo e($students->links()); ?></p>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bnsp\junior-programmer-app\resources\views/schedules/index.blade.php ENDPATH**/ ?>