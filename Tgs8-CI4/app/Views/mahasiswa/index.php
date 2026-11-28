
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Sistem Akademik</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

<div class="container">

    <h1>Sistem Akademik</h1>

    <nav class="navbar">
        <a href="<?= base_url('/') ?>">Dashboard</a>
        <a href="<?= base_url('mahasiswa') ?>">Data Mahasiswa</a>
    </nav>

    <?php if (session()->getFlashdata('success')): ?>
        <p style="color:green">
            <?= session()->getFlashdata('success') ?>
        </p>
    <?php endif; ?>

    <section class="summary">
        <div class="summary-card">
            <h3>Total Mahasiswa</h3>
            <p><?= count($mahasiswa) ?> Mahasiswa</p>
        </div>
    </section>

    <section class="content">

        <div class="content-header">
            <div>
                <h2>Daftar Mahasiswa</h2>
                <p>Kelola data mahasiswa yang terdaftar.</p>
            </div>

            <a href="<?= base_url('mahasiswa/create') ?>" class="btn btn-primary">
                + Tambah Mahasiswa
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Prodi</th>
                        <th>Angkatan</th>
                        <th>Fakultas</th>
                        <th>Kelas</th>
                        <th>IPK</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($mahasiswa)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($mahasiswa as $m): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($m['nim']) ?></td>
                        <td><?= esc($m['nama']) ?></td>
                        <td><?= esc($m['email']) ?></td>
                        <td><?= esc($m['prodi']) ?></td>
                        <td><?= esc($m['angkatan']) ?></td>
                        <td><?= esc($m['fakultas'] ?? '-') ?></td>
                        <td><?= esc($m['kelas'] ?? '-') ?></td>
                        <td><?= esc($m['ipk']) ?></td>

                        <td class="action-buttons">

                            <a href="<?= base_url('mahasiswa/edit/' . $m['id']) ?>"
                               class="btn btn-edit">
                                Edit
                            </a>

                            <form action="<?= base_url('mahasiswa/delete/' . $m['id']) ?>"
                                  method="post"
                                  onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">

                                <?= csrf_field() ?>

                                <button type="submit" class="btn btn-delete">
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>
                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10" class="empty-data">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </section>

</div>

</body>
</html>