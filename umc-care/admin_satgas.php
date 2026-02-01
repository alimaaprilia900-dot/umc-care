<?php
include 'config.php';
session_start();

// Cek apakah yang login adalah Satgas
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'satgas') {
    header("Location: index.php");
    exit();
}

// Ambil semua data laporan
$query = "SELECT laporan.*, users.nama FROM laporan 
          JOIN users ON laporan.id_user = users.id_user 
          ORDER BY tgl_lapor DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Satgas - UMC Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .card-table { border-radius: 15px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .img-preview { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd; }
        .btn-aksi { border-radius: 20px; font-weight: bold; text-decoration: none; padding: 5px 15px; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-danger">Data Laporan Masuk</h2>
        <a href="logout.php" class="btn btn-outline-dark btn-sm">Log Out</a>
    </div>

    <div class="card card-table p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Pelapor</th>
                        <th>Kasus</th>
                        <th class="text-center">Bukti</th>
                        <th>Status</th>
                        <th class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>
                            <strong><?= $row['is_anonim'] ? '🛡️ Anonim' : $row['nama']; ?></strong>
                        </td>
                        <td><?= $row['judul']; ?></td>
                        <td class="text-center">
                            <?php 
                            // CEK FOTO: Pastikan nama kolom di database kamu adalah 'bukti_foto'
                            $foto = $row['bukti_foto']; 
                            if(!empty($foto) && file_exists("uploads/" . $foto)): ?>
                                <img src="uploads/<?= $foto; ?>" class="img-preview">
                            <?php else: ?>
                                <span class="text-muted small">No Photo</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-info text-dark"><?= $row['status']; ?></span>
                        </td>
                        <td class="text-center">
    <a href="detail_laporan.php?id=<?= $row['id_laporan']; ?>" class="btn btn-primary btn-sm">
       LIHAT DETAIL
    </a>
</td>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>