<?php $__env->startSection('title', 'Sertifikat'); ?>

<?php $__env->startSection('content'); ?>
<section class="panel">
    <h2>Sertifikat Kompetensi</h2>
    <p><strong>Nomor:</strong> <?php echo e($certificateNumber); ?></p>
    <p>Diberikan kepada <strong><?php echo e($student->name); ?></strong>.</p>
    <p><?php echo e($statement); ?></p>
    <p><strong>Tanggal Uji:</strong> <?php echo e($student->test_date->format('d/m/Y')); ?></p>
    <a class="button" href="<?php echo e(route('certificates.pdf', $student)); ?>">Cetak PDF</a>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bnsp\junior-programmer-app\resources\views/certificates/show.blade.php ENDPATH**/ ?>