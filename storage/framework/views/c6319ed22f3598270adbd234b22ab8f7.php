<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>
<section class="hero">
    <div>
        <h2>Selamat datang di aplikasi pendaftaran Uji Kompetensi Pemrogram Junior</h2>
        <p>Kelola peserta, jadwal ujian, nilai, dan cetak sertifikat kompetensi secara mudah dalam satu dashboard sederhana.</p>
    </div>
    <div class="actions actions-start">
        <a class="button" href="<?php echo e(route('peserta.create')); ?>">Daftar Peserta Baru</a>
        <a class="button secondary" href="<?php echo e(route('peserta.index')); ?>">Lihat Semua Peserta</a>
    </div>
</section>
<section class="grid">
    <div class="metric"><span>Total Peserta</span><strong><?php echo e($totalStudents); ?></strong></div>
    <div class="metric"><span>Peserta Kompeten</span><strong><?php echo e($passedStudents); ?></strong></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bnsp\junior-programmer-app\resources\views/home.blade.php ENDPATH**/ ?>