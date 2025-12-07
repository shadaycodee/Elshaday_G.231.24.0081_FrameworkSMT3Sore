

<?php $__env->startSection('content'); ?>
<div class="container mt-4">

    <!-- Judul -->
    <h2 class="mb-3">Data Program Studi</h2>

    <!-- Tombol Tambah -->
    <a href="<?php echo e(route('progdis.create')); ?>" class="btn btn-success mb-3">
        Tambah Data
    </a>

    <!-- Pesan sukses -->
    <?php if($message = Session::get('success')): ?>
        <div class="alert alert-success"><?php echo e($message); ?></div>
    <?php endif; ?>

    <!-- Tabel data -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th width="50">No</th>
                <th>Nama Fakultas</th>
                <th>Nama Program Studi</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $progdi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($item->nm_fakultas); ?></td>
                <td><?php echo e($item->nm_progdi); ?></td>

                <td>
                    <form action="<?php echo e(route('progdis.destroy', $item->id_progdi)); ?>" method="POST">

                        <!-- tombol edit -->
                        <a href="<?php echo e(route('progdis.edit', $item->id_progdi)); ?>"
                           class="btn btn-primary btn-sm">Edit</a>

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>

                        <!-- tombol delete -->
                        <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                                class="btn btn-danger btn-sm">
                            Delete
                        </button>

                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <div>
        <?php echo $progdi->links(); ?>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Semester 3\akademikdb\framework\resources\views/progdis/index.blade.php ENDPATH**/ ?>