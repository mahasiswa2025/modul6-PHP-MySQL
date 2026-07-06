<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_produk'];
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];

    $sql = "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama', $harga, $stok)";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - STITEK Store</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .form-container { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); max-width: 600px; margin: 0 auto; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-shop me-2"></i> STITEK Store Admin</a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="form-container">
            <div class="d-flex align-items-center border-bottom pb-3 mb-4">
                <a href="index.php" class="btn btn-outline-secondary btn-sm me-3"><i class="bi bi-arrow-left"></i> Kembali</a>
                <h2 class="h5 mb-0 text-dark fw-bold">Tambah Produk Baru</h2>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="tambah.php" method="POST">
                <div class="mb-3">
                    <label for="nama_produk" class="form-label fw-medium">Nama Produk</label>
                    <input type="text" class="form-control" id="nama_produk" name="nama_produk" required placeholder="Contoh: Laptop Asus ROG">
                </div>
                
                <div class="mb-3">
                    <label for="harga" class="form-label fw-medium">Harga (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" id="harga" name="harga" required min="0" placeholder="0">
                    </div>
                </div>

                <div class="mb-4">
                    <label for="stok" class="form-label fw-medium">Stok Awal</label>
                    <input type="number" class="form-control" id="stok" name="stok" required min="0" placeholder="0">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success fw-semibold"><i class="bi bi-save me-1"></i> Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
