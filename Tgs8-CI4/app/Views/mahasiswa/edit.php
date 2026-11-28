<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <div class="container">
        <header>
            <h1>Sistem Akademik</h1>
            <p>Form Edit Data Mahasiswa</p>

            <nav class="menu">
                <a href="<?= base_url('/mahasiswa') ?>">Data Mahasiswa</a>
                <a href="<?= base_url('/mahasiswa/create') ?>">Tambah Mahasiswa</a>
            </nav>
        </header>

        <section class="content">
            <h2>Edit Mahasiswa</h2>

            <?php $validation = session('validation'); ?>

            <form action="<?= base_url('/mahasiswa/update/' . $mahasiswa['id']) ?>" method="post">
                <?= csrf_field() ?>

                <p>NIM</p>
                <input type="text" name="nim"
                    value="<?= old('nim', $mahasiswa['nim']) ?>" required>
                <?php if ($validation && $validation->hasError('nim')): ?>
                    <p style="color:red"><?= $validation->getError('nim') ?></p>
                <?php endif; ?>

                <p>Nama</p>
                <input type="text" name="nama"
                    value="<?= old('nama', $mahasiswa['nama']) ?>" required>
                <?php if ($validation && $validation->hasError('nama')): ?>
                    <p style="color:red"><?= $validation->getError('nama') ?></p>
                <?php endif; ?>

                <p>Email</p>
                <input type="email" name="email"
                    value="<?= old('email', $mahasiswa['email']) ?>" required>
                <?php if ($validation && $validation->hasError('email')): ?>
                    <p style="color:red"><?= $validation->getError('email') ?></p>
                <?php endif; ?>

                <p>Program Studi</p>
                <input type="text" name="prodi"
                    value="<?= old('prodi', $mahasiswa['prodi']) ?>" required>
                <?php if ($validation && $validation->hasError('prodi')): ?>
                    <p style="color:red"><?= $validation->getError('prodi') ?></p>
                <?php endif; ?>

                <p>Angkatan</p>
                <input type="number" name="angkatan"
                    value="<?= old('angkatan', $mahasiswa['angkatan']) ?>" required>
                <?php if ($validation && $validation->hasError('angkatan')): ?>
                    <p style="color:red"><?= $validation->getError('angkatan') ?></p>
                <?php endif; ?>

                <p>Fakultas</p>
                <input type="text" name="fakultas"
                    value="<?= old('fakultas', $mahasiswa['fakultas'] ?? '') ?>" required>
                <?php if ($validation && $validation->hasError('fakultas')): ?>
                    <p style="color:red"><?= $validation->getError('fakultas') ?></p>
                <?php endif; ?>

                <p>Kelas</p>
                <input type="text" name="kelas"
                    value="<?= old('kelas', $mahasiswa['kelas'] ?? '') ?>" required>
                <?php if ($validation && $validation->hasError('kelas')): ?>
                    <p style="color:red"><?= $validation->getError('kelas') ?></p>
                <?php endif; ?>

                <p>IPK</p>
                <input type="number" name="ipk" step="0.01" min="0" max="4"
                    value="<?= old('ipk', $mahasiswa['ipk']) ?>" required>
                <?php if ($validation && $validation->hasError('ipk')): ?>
                    <p style="color:red"><?= $validation->getError('ipk') ?></p>
                <?php endif; ?>

                <br><br>
                <button type="submit">Simpan Perubahan</button>
                <a href="<?= base_url('/mahasiswa') ?>">Kembali</a>
            </form>
        </section>
    </div>
</body>
</html>