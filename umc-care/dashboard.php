<?php
include 'config.php';
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$nama_user = $_SESSION['nama'];

// LOGIKA KIRIM LAPORAN
if (isset($_POST['kirim_laporan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi_laporan']);
    $is_anonim = isset($_POST['is_anonim']) ? 1 : 0;
    
    $foto_final = "";
    if (!empty($_FILES['foto']['name'])) {
        $ekstensi = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $foto_final = "IMG_" . date("YmdHis") . "_" . uniqid() . "." . $ekstensi;
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto_final);
    }

    $query = "INSERT INTO laporan (id_user, judul, isi_laporan, bukti_foto, is_anonim, status, tgl_lapor) 
              VALUES ('$id_user', '$judul', '$isi', '$foto_final', '$is_anonim', 'PENDING', NOW())";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Laporan berhasil dikirim!'); window.location='dashboard.php';</script>";
    }
}

// AMBIL DATA STATISTIK USER
$jml_lapor = mysqli_num_rows(mysqli_query($conn, "SELECT id_laporan FROM laporan WHERE id_user = '$id_user'"));
$jml_selesai = mysqli_num_rows(mysqli_query($conn, "SELECT id_laporan FROM laporan WHERE id_user = '$id_user' AND status = 'SELESAI'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - UMC Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
        .navbar-umc { background: linear-gradient(135deg, #dc3545 0%, #8b0000 100%); color: white; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .stat-card { background: white; border-radius: 15px; padding: 20px; text-align: center; border-bottom: 4px solid #dc3545; }
        .btn-umc { background: #dc3545; color: white; border-radius: 10px; font-weight: 600; padding: 10px 20px; transition: 0.3s; border: none; }
        .btn-umc:hover { background: #a71d2a; transform: translateY(-2px); color: white; }
        .form-control { border-radius: 10px; padding: 12px; background: #f8f9fa; border: 1px solid #ddd; }
        .status-badge { font-size: 11px; padding: 5px 12px; border-radius: 20px; font-weight: bold; }
    </style>
</head>
<body>

    <nav class="navbar navbar-umc shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1 fw-bold">UMC-CARE</span>
            <div class="d-flex align-items-center">
                <span class="me-3 d-none d-md-inline">Halo, <strong><?= $nama_user ?></strong></span>
                <a href="logout.php" class="btn btn-sm btn-light fw-bold text-danger rounded-pill">Keluar</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row g-4">
            
            <div class="col-lg-7">
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="stat-card">
                            <h3 class="fw-bold mb-0"><?= $jml_lapor ?></h3>
                            <small class="text-muted">Total Laporan</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card" style="border-bottom-color: #198754;">
                            <h3 class="fw-bold mb-0"><?= $jml_selesai ?></h3>
                            <small class="text-muted">Laporan Selesai</small>
                        </div>
                    </div>
                </div>

                <div class="card card-custom p-4">
                    <h4 class="fw-bold mb-3 text-danger">Buat Laporan Baru</h4>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Judul/Topik Masalah</label>
                            <input type="text" name="judul" class="form-control" placeholder="Tuliskan judul singkat..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Detail Kronologi</label>
                            <textarea name="isi_laporan" class="form-control" rows="5" placeholder="Ceritakan kejadian secara detail..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Unggah Bukti (Foto)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                        </div>
                        <div class="mb-4 p-3 bg-light rounded-3 border-start border-danger border-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_anonim" id="anon">
                                <label class="form-check-label fw-bold text-dark" for="anon">Sembunyikan Identitas (Anonim)</label>
                            </div>
                            <small class="text-muted">Nama Anda tidak akan terlihat oleh Satgas jika opsi ini aktif.</small>
                        </div>
                        <button type="submit" name="kirim_laporan" class="btn btn-umc w-100 shadow">Kirim Aduan Sekarang</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Laporan Saya</h5>
                    <a href="riwayat_laporan.php" class="text-danger small fw-bold text-decoration-none">Lihat Semua →</a>
                </div>

                <div class="riwayat-container">
                    <?php
                    $q_riwayat = "SELECT * FROM laporan WHERE id_user = '$id_user' ORDER BY tgl_lapor DESC LIMIT 5";
                    $res_riwayat = mysqli_query($conn, $q_riwayat);
                    
                    if(mysqli_num_rows($res_riwayat) > 0):
                        while($row = mysqli_fetch_assoc($res_riwayat)):
                            $st = $row['status'];
                            $badge = ($st == 'PENDING') ? 'bg-warning text-dark' : (($st == 'DIPROSES') ? 'bg-info text-dark' : 'bg-success text-white');
                    ?>
                        <div class="card card-custom mb-3 p-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="fw-bold mb-1 text-truncate" style="max-width: 200px;"><?= $row['judul'] ?></h6>
                                    <small class="text-muted d-block mb-2"><?= date('d M Y', strtotime($row['tgl_lapor'])) ?></small>
                                    <span class="status-badge <?= $badge ?>"><?= $st ?></span>
                                </div>
                                <a href="lacak_detail.php?id=<?= $row['id_laporan'] ?>" class="btn btn-sm btn-outline-danger px-3 rounded-pill">Lacak</a>
                            </div>
                        </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                        <div class="card card-custom p-4 text-center">
                            <p class="text-muted small mb-0">Belum ada riwayat laporan.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>