

<?php $__env->startSection('content'); ?>
<div class="container mt-4">

    <h3>Edit Data Pribadi Mahasiswa</h3>

    <form action="<?php echo e(route('pribadi.update', $pribadi->id_pribadi)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label>NIK</label>
            <input type="text"
                   name="nik"
                   class="form-control"
                   value="<?php echo e($pribadi->nik); ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Nama Mahasiswa</label>
            <input type="text"
                   name="nama_mahasiswa"
                   class="form-control"
                   value="<?php echo e($pribadi->nama_mahasiswa); ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Tempat Lahir</label>
            <input type="text"
                   name="tempat_lahir"
                   class="form-control"
                   value="<?php echo e($pribadi->tempat_lahir); ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date"
                   name="tanggal_lahir"
                   class="form-control"
                   value="<?php echo e($pribadi->tanggal_lahir); ?>"
                   required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="<?php echo e(route('pribadi.index')); ?>" class="btn btn-secondary">Kembali</a>

    </form>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Semester 3\akademikdb\framework\resources\views/pribadi/edit.blade.php ENDPATH**/ ?>