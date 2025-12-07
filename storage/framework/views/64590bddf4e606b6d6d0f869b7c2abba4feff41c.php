

<?php $__env->startSection('content'); ?>
<div class="container mt-4">

    <!-- Judul halaman -->
    <h2 class="mb-3">Data Pribadi Mahasiswa</h2>

    <!-- Tombol tambah data -->
    <a href="<?php echo e(route('pribadi.create')); ?>" class="btn btn-success mb-3">
        Tambah Data
    </a>

    <!-- Pesan sukses -->
    <?php if($message = Session::get('success')): ?>
        <div class="alert alert-success"><?php echo e($message); ?></div>
    <?php endif; ?>

    <!-- Tabel data pribadi -->
    <table class="table table-bordered table-striped">
        <thead class="thead-light">
            <tr>
                <th width="50">No</th>
                <th>NIK</th>
                <th>Nama Mahasiswa</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $__currentLoopData = $pribadi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <!-- Nomor urut -->
                <td><?php echo e($loop->iteration); ?></td>

                <!-- Menampilkan kolom -->
                <td><?php echo e($item->nik); ?></td>
                <td><?php echo e($item->nama_mahasiswa); ?></td>
                <td><?php echo e($item->tempat_lahir); ?></td>
                <td><?php echo e($item->tanggal_lahir); ?></td>

                <td>
                    <!-- Form hapus data -->
                    <form action="<?php echo e(route('pribadi.destroy', $item->id_pribadi)); ?>" method="POST">

                        <!-- Tombol edit -->
                        <a href="<?php echo e(route('pribadi.edit', $item->id_pribadi)); ?>"
                           class="btn btn-primary btn-sm">Edit</a>

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>

                        <!-- Tombol delete -->
                        <button type="submit" 
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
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
        <?php echo $pribadi->links(); ?>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Semester 3\akademikdb\framework\resources\views/pribadi/index.blade.php ENDPATH**/ ?>