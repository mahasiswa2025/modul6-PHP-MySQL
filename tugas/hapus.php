<?php
include 'koneksi.php';

// Mengambil id_produk dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Query untuk menghapus data
    $sql = "DELETE FROM produk WHERE id_produk=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: index.php");
    exit();
}
$conn->close();
?>
