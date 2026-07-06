<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - Toko Online</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .navbar-brand { font-weight: 700; }
        .table-container { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .table > :not(caption) > * > * { padding: 1rem 0.5rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-shop me-2"></i> STITEK Store Admin</a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h2 class="h4 mb-0 text-dark fw-bold">Daftar Produk</h2>
                <a href="tambah.php" class="btn btn-success fw-semibold"><i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="text-center" style="width: 5%">ID</th>
                            <th scope="col" style="width: 35%">Nama Produk</th>
                            <th scope="col" style="width: 20%">Harga (Rp)</th>
                            <th scope="col" class="text-center" style="width: 15%">Stok</th>
                            <th scope="col" class="text-center" style="width: 25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        include 'koneksi.php'; 
                        $sql = "SELECT id_produk, nama_produk, harga, stok FROM produk"; 
                        $result = $conn->query($sql); 
              
                        if ($result->num_rows > 0) { 
                            while ($row = $result->fetch_assoc()) { 
                                // Logic warna badge stok
                                $stok = (int)$row['stok'];
                                if ($stok <= 0) {
                                    $stokBadge = "<span class='badge bg-danger rounded-pill px-3 py-2'>Habis</span>";
                                } elseif ($stok < 10) {
                                    $stokBadge = "<span class='badge bg-warning text-dark rounded-pill px-3 py-2'>$stok (Menipis)</span>";
                                } else {
                                    $stokBadge = "<span class='badge bg-success rounded-pill px-3 py-2'>$stok</span>";
                                }

                                echo "<tr>"; 
                                echo "<td class='text-center fw-medium text-secondary'>" . $row["id_produk"] . "</td>"; 
                                echo "<td class='fw-semibold'>" . htmlspecialchars($row["nama_produk"]) . "</td>"; 
                                echo "<td>Rp " . number_format($row["harga"], 0, ',', '.') . "</td>"; 
                                echo "<td class='text-center'>$stokBadge</td>"; 
                                echo "<td class='text-center'>";
                                echo "<a href='edit.php?id=" . $row["id_produk"] . "' class='btn btn-sm btn-outline-primary me-2'><i class='bi bi-pencil me-1'></i> Edit</a>";
                                echo "<a href='hapus.php?id=" . $row["id_produk"] . "' onclick='return confirm(\"Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.\")' class='btn btn-sm btn-outline-danger'><i class='bi bi-trash me-1'></i> Hapus</a>";
                                echo "</td>"; 
                                echo "</tr>"; 
                            } 
                        } else { 
                            echo "<tr><td colspan='5' class='text-center py-4 text-muted'><i class='bi bi-inbox fs-4 d-block mb-2'></i> Tidak ada produk yang ditemukan.</td></tr>"; 
                        } 
                        $conn->close(); 
                        ?> 
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
