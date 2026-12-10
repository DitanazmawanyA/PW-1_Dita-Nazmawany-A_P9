<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $query = mysqli_query($conn, "DELETE FROM buku WHERE id = $id");

    if ($query) {
        echo "<script>
            alert('Data buku berhasil dihapus!');
            window.location='index.php';
        </script>";
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit;
}
?>