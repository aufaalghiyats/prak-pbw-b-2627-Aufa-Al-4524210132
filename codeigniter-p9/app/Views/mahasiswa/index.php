
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <div class="container">
        <header>
            <h1>Sistem Akademik</h1>
            <p>Dashboard Data Mahasiswa</p>

            <nav class="menu">
                <a href="<?= base_url('/mahasiswa') ?>">Data Mahasiswa</a>
                <a href="<?= base_url('/mahasiswa/create') ?>">Tambah Mahasiswa</a>
            </nav>
        </header>

        <section class="cards">
            <div class="card">
                <h3>Total Mahasiswa</h3>
                <p><?= count($mahasiswa) ?> Mahasiswa</p>
            </div>

            <div class="card">
                <h3>Program Studi</h3>
                <p>Akademik</p>
            </div>

            <div class="card">
                <h3>Status Sistem</h3>
                <p>Aktif</p>
            </div>
        </section>

        <section class="content">
            <h2>Daftar Mahasiswa</h2>

            <table>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>IPK</th>
                </tr>

                <?php foreach ($mahasiswa as $mhs): ?>
                <tr>
                    <td><?= esc($mhs['nim']) ?></td>
                    <td><?= esc($mhs['nama']) ?></td>
                    <td><?= esc($mhs['prodi']) ?></td>
                    <td><?= esc($mhs['ipk']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        </section>
    </div>
</body>
</html>