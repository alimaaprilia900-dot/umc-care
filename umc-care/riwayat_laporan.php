<?php
include 'config.php';
session_start();

// Pastikan yang akses adalah Mahasiswa
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// Ambil data laporan milik mahasiswa ini saja
$query = "SELECT * FROM laporan WHERE id_user = '$id_user' ORDER BY tgl_lapor DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Laporan Saya - UMC Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fdfdfd; font-family: 'Poppins', sans-serif; }
        .card-laporan { border: none; border-radius: 15px; transition: 0.3s; border-left: 5px solid #dc3545; }
        .card-laporan:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .status-badge { border-radius: 20px; padding: 5px 15px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Lacak Laporan Saya</h2>
        <a href="lapor.php" class="btn btn-outline-danger btn-sm rounded-pill">Buat Laporan Baru</a>
    </div>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <div class="row">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-12 mb-3">
                <div class="card card-laporan shadow-sm p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="fw-bold mb-1"><?= $row['judul']; ?></h5>
                            <p class="text-muted small mb-0">Dilaporkan pada: <?= date('d M Y', strtotime($row['tgl_lapor'])); ?></p>
                        </div>
                        <div class="col-md-2 text-center">
                            <?php 
                                $st = $row['status'];
                                $color = ($st == 'PENDING') ? 'warning' : (($st == 'DIPROSES') ? 'info' : 'success');
                            ?>
                            <span class="badge bg-<?= $color; ?> text-dark status-badge"><?= $st; ?></span>
                        </div>
                        <div class="col-md-2 text-end">
                            <a href="lacak_detail.php?id=<?= $row['id_laporan']; ?>" class="btn btn-danger btn-sm rounded-pill px-3">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <p class="text-muted">Kamu belum pernah mengirimkan laporan.</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>