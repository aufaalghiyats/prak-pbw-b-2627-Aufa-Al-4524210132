
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <div class="container">
        <header>
            <h1>Sistem Akademik</h1>
            <p>Form Tambah Data Mahasiswa</p>

            <nav class="menu">
                <a href="<?= base_url('/mahasiswa') ?>">Data Mahasiswa</a>
                <a href="<?= base_url('/mahasiswa/create') ?>">Tambah Mahasiswa</a>
            </nav>
        </header>

        <section class="content">
            <h2>Tambah Mahasiswa</h2>

            <form action="<?= base_url('/mahasiswa/store') ?>" method="post">
                <?= csrf_field() ?>

                <p>NIM</p>
                <input type="text" name="nim" required>

                <p>Nama</p>
                <input type="text" name="nama" required>

                <p>Program Studi</p>
                <input type="text" name="prodi" required>

                <p>IPK</p>
                <input type="number" name="ipk" step="0.01" min="0" max="4" required>

                <br><br>
                <button type="submit">Simpan Data</button>
            </form>
        </section>
    </div>
</body>
</html>