

<?php $__env->startSection('content'); ?>
<div class="container mt-4">

    <!-- Judul -->
    <h2 class="mb-3">Edit Program Studi</h2>

    <form action="<?php echo e(route('progdis.update', $progdi->id_progdi)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <!-- Input Fakultas -->
        <div class="mb-3">
            <label>Nama Fakultas</label>
            <input type="text" name="nm_fakultas" 
                   value="<?php echo e($progdi->nm_fakultas); ?>" class="form-control" required>
        </div>

        <!-- Input Progdi -->
        <div class="mb-3">
            <label>Nama Program Studi</label>
            <input type="text" name="nm_progdi" 
                   value="<?php echo e($progdi->nm_progdi); ?>" class="form-control" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="<?php echo e(route('progdis.index')); ?>" class="btn btn-secondary">Kembali</a>

    </form>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Semester 3\akademikdb\framework\resources\views/progdis/edit.blade.php ENDPATH**/ ?>