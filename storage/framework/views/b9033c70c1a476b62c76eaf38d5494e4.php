<?php $__env->startSection('title', 'Detail Peserta'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-title">
    <div>
        <h2><?php echo e($student->name); ?></h2>
        <p>Detail lengkap peserta yang terdaftar untuk uji kompetensi.</p>
    </div>
    <?php if($student->avatar): ?>
        <div class="meta-avatar">
            <img src="<?php echo e(asset('storage/' . $student->avatar)); ?>" alt="Avatar <?php echo e($student->name); ?>">
        </div>
    <?php endif; ?>
    <div class="actions actions-end">
        <a class="button secondary" href="<?php echo e(route('peserta.index')); ?>">Kembali</a>
    </div>
</div>
<section class="panel card">
    <div class="grid">
        <div>
            <h3>Informasi Kontak</h3>
            <p><strong>Email</strong><br><?php echo e($student->email); ?></p>
            <p><strong>WhatsApp</strong><br><?php echo e($student->phone); ?></p>
            <p><strong>Alamat</strong><br><?php echo e($student->address); ?></p>
        </div>
        <div>
            <h3>Detail Uji</h3>
            <p><strong>Pendidikan</strong><br><?php echo e($student->education); ?></p>
            <p><strong>Bahasa</strong><br><?php echo e($student->programming_language); ?></p>
            <p><strong>Tanggal Uji</strong><br><?php echo e($student->test_date->format('d/m/Y')); ?></p>
            <p><strong>Status</strong><br><span class="badge <?php echo e($student->status); ?>"><?php echo e($student->status_label); ?></span></p>
            <p><strong>Nilai</strong><br><?php echo e($student->score ?? '-'); ?></p>
        </div>
    </div>
    <div class="actions actions-gap-top">
        <a class="button" href="<?php echo e(route('certificates.show', $student)); ?>">Lihat Sertifikat</a>
        <a class="button secondary" href="<?php echo e(route('peserta.edit', $student)); ?>">Edit</a>
        <form method="post" action="<?php echo e(route('peserta.destroy', $student)); ?>" onsubmit="return confirm('Hapus data peserta ini?')">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button class="danger" type="submit">Hapus</button>
        </form>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bnsp\junior-programmer-app\resources\views/students/show.blade.php ENDPATH**/ ?>