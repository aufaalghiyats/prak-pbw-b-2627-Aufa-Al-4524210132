<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h2>Data Mahasiswa</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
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
</body>
</html>