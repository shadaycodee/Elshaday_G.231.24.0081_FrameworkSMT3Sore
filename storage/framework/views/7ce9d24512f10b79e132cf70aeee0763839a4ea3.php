<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Program Studi</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
<div class="container mt-4">

    <!-- Judul Halaman -->
    <h2>Tambah Data Program Studi</h2>

    <!-- Tombol Back -->
    <a href="<?php echo e(route('progdi.index')); ?>" class="btn btn-secondary mb-3">Kembali</a>

    <!-- Form Tambah Data -->
    <form action="<?php echo e(route('progdi.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <!-- Input Nama Fakultas -->
        <div class="form-group mb-3">
            <label for="nm_fakultas">Nama Fakultas</label>
            <input 
                type="text" 
                name="nm_fakultas" 
                class="form-control"
                id="nm_fakultas"
                placeholder="Masukkan nama fakultas"
                required>
        </div>

        <!-- Input Nama Program Studi -->
        <div class="form-group mb-3">
            <label for="nm_progdi">Nama Program Studi</label>
            <input 
                type="text" 
                name="nm_progdi" 
                class="form-control"
                id="nm_progdi"
                placeholder="Masukkan nama program studi"
                required>
        </div>

        <!-- Tombol Submit -->
        <button type="submit" class="btn btn-success">Simpan Data</button>
    </form>
</div>
</body>
</html>
<?php /**PATH D:\praktikkum\framework\resources\views/progdi/create.blade.php ENDPATH**/ ?>