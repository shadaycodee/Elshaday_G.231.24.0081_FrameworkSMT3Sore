

<?php $__env->startSection('content'); ?>
<div class="container mt-4">

    <!-- Judul halaman pencarian -->
    <h3>Hasil Pencarian Mahasiswa</h3>

    <!-- Form pencarian -->
    <form action="<?php echo e(route('mahasiswa.search')); ?>" method="GET" class="mb-3">

        <!-- Input pencarian berdasarkan nama -->
        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
               placeholder="Cari nama mahasiswa..."
               class="form-control w-50 d-inline">

        <!-- Tombol cari -->
        <button class="btn btn-primary">Cari</button>

        <!-- Tombol kembali ke halaman index mahasiswa -->
        <a href="<?php echo e(route('mahasiswa.index')); ?>" class="btn btn-secondary">Kembali</a>
    </form>

    <!-- Tabel hasil pencarian nama mahasiswa -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIK</th>
                <th>Nama Mahasiswa</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>NIM</th>
            </tr>
        </thead>

        <tbody>
            <!-- Loop hasil pencarian -->
            <?php $__currentLoopData = $pribadi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($item->nik); ?></td>
                <td><?php echo e($item->nama_mahasiswa); ?></td>
                <td><?php echo e($item->tempat_lahir); ?></td>
                <td><?php echo e($item->tanggal_lahir); ?></td>
                <td><?php echo e($item->nim); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\praktikkum\framework\resources\views/mahasiswa/search.blade.php ENDPATH**/ ?>