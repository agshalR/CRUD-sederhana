<?php $__env->startSection('title', 'Edit Peserta'); ?>

<?php $__env->startSection('content'); ?>
<section class="panel">
    <h2>Edit Data Peserta</h2>
    <form method="post" action="<?php echo e(route('peserta.update', $student)); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('students.form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\bnsp\junior-programmer-app\resources\views/students/edit.blade.php ENDPATH**/ ?>