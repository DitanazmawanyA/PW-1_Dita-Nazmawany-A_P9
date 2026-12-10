<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM buku WHERE id='$id'");
$buku = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $stok = $_POST['stok'];
    $edisi = $_POST['edisi'];

    $query = mysqli_query($conn, "UPDATE buku SET
        judul='$judul',
        penulis='$penulis',
        penerbit='$penerbit',
        stok='$stok',
        edisi='$edisi'
        WHERE id='$id'");

    if ($query) {
        echo "<script>
            alert('Data buku berhasil diperbarui!');
            window.location='index.php';
        </script>";
    } else {
        echo "Gagal memperbarui data!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
</head>
<body>

<h2>Edit Data Buku</h2>

<form method="POST">
    Judul Buku:<br>
    <input type="text" name="judul"
    value="<?= htmlspecialchars($buku['judul']); ?>" required><br><br>

    Penulis:<br>
    <input type="text" name="penulis"
    value="<?= htmlspecialchars($buku['penulis']); ?>" required><br><br>

    Penerbit:<br>
    <input type="text" name="penerbit"
    value="<?= htmlspecialchars($buku['penerbit']); ?>" required><br><br>

    Stok:<br>
    <input type="number" name="stok" min="0"
    value="<?= $buku['stok']; ?>" required><br><br>

    Edisi:<br>
    <input type="text" name="edisi"
    value="<?= htmlspecialchars($buku['edisi']); ?>" required><br><br>

    <button type="submit" name="update">Update Buku</button>
    <a href="index.php">Kembali</a>
</form>

</body>
</html>