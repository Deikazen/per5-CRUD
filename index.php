<?php
require_once 'data.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Daftar Kelas Online</title>
</head>

<body>
    <h1>Daftar Kelas</h1>
    <ul>
        <?php Kelas::tampilkanKelas(); ?>
    </ul>

    <h3>Tambah Kelas Baru</h3>
    <form method="POST" action="tambah_kelas.php">
        <input type="text" name="nama" placeholder="Nama Kelas" required>
        <input type="number" name="kapasitas" placeholder="Kapasitas" required>
        <button type="submit">Tambah</button>
    </form>
</body>

</html>