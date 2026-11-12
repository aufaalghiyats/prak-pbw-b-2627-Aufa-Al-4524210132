<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Tambah Data Mahasiswa</h2>

    <form action="/mahasiswa/store" method="post">
        <label>NIM:</label><br>
        <input type="text" name="nim" required><br><br>

        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Program Studi:</label><br>
        <input type="text" name="prodi" required><br><br>

        <label>IPK:</label><br>
        <input type="number" name="ipk" step="0.01" min="0" max="4" required><br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="/mahasiswa">Kembali</a>
</body>
</html>