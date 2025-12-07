

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Daftar Mahasiswa Baru</h2>

    <form action="<?php echo e(route('mahasiswa.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <input type="hidden" name="id_pribadi" value="<?php echo e($pribadi->id_pribadi); ?>">

        <div class="form-group mb-2">
            <label>NIK</label>
            <input type="text" class="form-control" value="<?php echo e($pribadi->nik); ?>" readonly>
        </div>

        <div class="form-group mb-2">
            <label>Nama Mahasiswa</label>
            <input type="text" class="form-control" value="<?php echo e($pribadi->nama_mahasiswa); ?>" readonly>
        </div>

        <div class="form-group mb-2">
            <label>Program Studi</label>
            <select name="id_progdi" class="form-control" required>
                <option value="">-- Pilih Program Studi --</option>
                <?php $__currentLoopData = $progdi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($p->id_progdi); ?>"><?php echo e($p->nm_progdi); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="form-group mb-2">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Daftar</button>
        <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Semester 3\akademikdb\framework\resources\views/mahasiswa/daftar.blade.php ENDPATH**/ ?>