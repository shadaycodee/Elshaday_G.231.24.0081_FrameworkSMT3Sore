

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Data Mahasiswa</h2>

    <!-- Pesan sukses -->
    <?php if($message = Session::get('success')): ?>
        <div class="alert alert-success"><?php echo e($message); ?></div>
    <?php endif; ?>

    <!-- Form Pencarian -->
    <form action="<?php echo e(route('mahasiswa.search')); ?>" method="GET" class="mb-3">
        <input type="text" name="search" value="<?php echo e($keyword ?? ''); ?>" placeholder="Cari nama mahasiswa" class="form-control" style="width:300px; display:inline-block;">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- Tabel Mahasiswa -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pribadi ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($p->nim); ?></td>
                <td><?php echo e($p->nama_mahasiswa); ?></td>
                <td><?php echo e($p->tempat_lahir); ?></td>
                <td><?php echo e($p->tanggal_lahir); ?></td>
                <td>
                    <?php if($p->status ?? false): ?>
                        <!-- Tombol sudah terdaftar mirip tombol daftar -->
                        <button class="btn btn-success btn-sm" disabled>Sudah Terdaftar</button>
                    <?php else: ?>
                        <a href="<?php echo e(route('mahasiswa.daftar', $p->id_pribadi)); ?>" class="btn btn-success btn-sm">Daftar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="text-center">Data tidak ditemukan</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <div>
        <?php echo $pribadi->links(); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Semester 3\akademikdb\framework\resources\views/mahasiswa/index.blade.php ENDPATH**/ ?>