<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM buku");
if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}

$total = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <h2>📚 Perpustakaan</h2>
    <span>Beranda | Kelola Buku</span>
</nav>

<section class="hero">
    <p>Selamat Datang di</p>
    <h1>Perpustakaan Digital</h1>
    <p>Membaca adalah jendela dunia.</p>
</section>

<div class="container">

    <div class="judul">
        <h2>📖 Daftar Buku</h2>
        <a href="tambah.php" class="tambah">
            + Tambah Buku
        </a>
    </div>

    <div class="table-wrapper">
    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Stok</th>
            <th>Edisi</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($data['judul']); ?></td>
            <td><?= htmlspecialchars($data['penulis']); ?></td>
            <td><?= htmlspecialchars($data['penerbit']); ?></td>
            <td><?= $data['stok']; ?></td>
            <td><?= htmlspecialchars($data['edisi']); ?></td>
            <td>
                <a class="edit"
                href="edit.php?id=<?= $data['id']; ?>">Edit</a>

                <a class="hapus"
                href="hapus.php?id=<?= $data['id']; ?>"
                onclick="return confirm('Yakin ingin menghapus buku?')">
                Hapus</a>
            </td>
        </tr>

        <?php } ?>
    </table>
    </div>

    <br>
    <p>📚 Total Buku: <b><?= $total; ?> Buku</b></p>

</div>

<footer class="footer">
    © 2026 Perpustakaan Digital
</footer>

</body>
</html>