

<?php $__env->startSection('content'); ?>

<div class="mt-4">

    <h2 class="mb-2">Data Program Studi</h2>

    <!-- Tombol Tambah -->
    <a href="<?php echo e(route('progdi.create')); ?>" class="btn btn-success mb-3">
        Tambah Progdi
    </a>

    <!-- Pesan Sukses -->
    <?php if($message = Session::get('success')): ?>
        <div class="alert alert-success">
            <?php echo e($message); ?>

        </div>
    <?php endif; ?>

    <!-- Tabel -->
    <table class="table table-bordered table-striped">
        <thead class="thead-light">
            <tr>
                <th width="60px">No</th>
                <th>Nama Fakultas</th>
                <th>Nama Program Studi</th>
                <th width="200px">Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $__currentLoopData = $progdi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($item->nm_fakultas); ?></td>
                <td><?php echo e($item->nm_progdi); ?></td>

                <td>
                    <form action="<?php echo e(route('progdi.destroy', $item->id)); ?>" method="POST">
                        
                        <!-- Edit -->
                        <a href="<?php echo e(route('progdi.edit', $item->id)); ?>" 
                           class="btn btn-primary btn-sm">Edit</a>

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>

                        <!-- Delete -->
                        <button type="submit" 
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus?')">
                            Delete
                        </button>

                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="mt-3">
        <?php echo $progdi->links(); ?>

    </div>
    
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\praktikkum\framework\resources\views/progdi/index.blade.php ENDPATH**/ ?>