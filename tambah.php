<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $stok = $_POST['stok'];
    $edisi = $_POST['edisi'];

    $query = mysqli_query($conn, "INSERT INTO buku
    (judul, penulis, penerbit, stok, edisi)
    VALUES ('$judul', '$penulis', '$penerbit', '$stok', '$edisi')");

    if ($query) {
        echo "<script>
            alert('Buku berhasil ditambahkan!');
            window.location='index.php';
        </script>";
        exit;
    } else {
        echo "Gagal menambahkan buku: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .form-box {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .form-box h2 {
            color: #123665;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
        }

        .simpan {
            background: #16a36a;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
        }

        .kembali {
            color: #123665;
            text-decoration: none;
            margin-left: 10px;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <h2>📚 Perpustakaan</h2>
    <span>Kelola Koleksi Buku</span>
</nav>

<div class="form-box">

    <h2>📖 Tambah Buku Baru</h2>

    <form method="POST">

        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="judul" placeholder="Masukkan judul buku" required>
        </div>

        <div class="form-group">
            <label>Penulis</label>
            <input type="text" name="penulis" placeholder="Masukkan nama penulis" required>
        </div>

        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit" placeholder="Masukkan penerbit" required>
        </div>

        <div class="form-group">
            <label>Jumlah Stok</label>
            <input type="number" name="stok" min="0" placeholder="Masukkan jumlah stok" required>
        </div>

        <div class="form-group">
            <label>Edisi Buku</label>
            <input type="text" name="edisi" placeholder="Contoh: Cetakan 1" required>
        </div>

        <button type="submit" name="simpan" class="simpan">
            Simpan Buku
        </button>

        <a href="index.php" class="kembali">Kembali</a>

    </form>

</div>

<footer class="footer">
    © 2026 Perpustakaan Digital
</footer>

</body>
</html>