<?php
include 'config.php';
session_start();

$id_lapor = $_GET['id'];
$query = "SELECT * FROM laporan WHERE id_laporan = '$id_lapor'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Proteksi agar mahasiswa tidak bisa intip laporan orang lain
if ($data['id_user'] != $_SESSION['id_user']) {
    die("Akses dilarang!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Status Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container">
        <div class="card p-4 shadow border-0" style="border-radius: 20px;">
            <a href="riwayat_laporan.php" class="text-decoration-none mb-3 d-block text-danger">← Kembali ke Riwayat</a>
            <h3 class="fw-bold">Detail Pelacakan Kasus</h3>
            <hr>
            
            <div class="mb-4">
                <label class="text-muted small fw-bold uppercase">Judul Laporan</label>
                <h5 class="fw-bold"><?= $data['judul'] ?></h5>
            </div>

            <div class="mb-4">
                <label class="text-muted small fw-bold uppercase">Status Saat Ini</label><br>
                <span class="badge bg-danger p-2 px-3"><?= $data['status'] ?></span>
            </div>

            <div class="mb-4">
                <label class="text-muted small fw-bold uppercase">Respon/Tindak Lanjut Satgas</label>
                <div class="p-3 bg-white border rounded mt-2 shadow-sm">
                    <?php if(!empty($data['catatan_satgas'])): ?>
                        <p class="mb-0 italic">"<?= $data['catatan_satgas'] ?>"</p>
                    <?php else: ?>
                        <p class="mb-0 text-muted italic">Belum ada catatan dari Satgas. Laporan kamu sedang dalam antrean verifikasi.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>