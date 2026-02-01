<?php
include 'config.php';
session_start();

// Proteksi: Hanya user yang login yang bisa melapor
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['kirim_laporan'])) {
    $id_user = $_SESSION['id_user'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi_laporan']);
    $is_anonim = isset($_POST['is_anonim']) ? 1 : 0;
    
    // Logika Unggah Foto dengan Perbaikan Nama File (Tanpa Spasi)
    $foto_final = "";
    if (!empty($_FILES['foto']['name'])) {
        $nama_asli = $_FILES['foto']['name'];
        $tmp_file = $_FILES['foto']['tmp_name'];
        
        // Ambil ekstensi file (jpg, png, dll)
        $ekstensi = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
        $ekstensi_boleh = ['jpg', 'jpeg', 'png'];

        if (in_array($ekstensi, $ekstensi_boleh)) {
            // Buat nama file baru yang bersih: bukti_IDUSER_TANGGALJAM.ekstensi
            $foto_final = "bukti_" . $id_user . "_" . date("YmdHis") . "." . $ekstensi;
            
            // Pindahkan ke folder uploads
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }
            move_uploaded_file($tmp_file, 'uploads/' . $foto_final);
        }
    }

    $query = "INSERT INTO laporan (id_user, judul, isi_laporan, bukti_foto, is_anonim, status, tgl_lapor) 
              VALUES ('$id_user', '$judul', '$isi', '$foto_final', '$is_anonim', 'Menunggu', NOW())";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Laporan berhasil terkirim secara aman!'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Laporan - UMC Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-umc { background-color: #dc3545; }
        .btn-umc { background-color: #dc3545; color: white; border: none; }
        .btn-umc:hover { background-color: #a71d2a; }
        .text-umc { color: #dc3545; }
        .card-lapor { border-top: 5px solid #dc3545; border-radius: 15px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark navbar-umc mb-4 shadow">
    <div class="container">
        <a href="dashboard.php" class="navbar-brand fw-bold">← Kembali ke Dashboard</a>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-lapor shadow-sm p-4">
                <h2 class="fw-bold text-umc mb-3">Form Pengaduan Mahasiswa</h2>
                <p class="text-muted small">Sampaikan laporan Anda dengan jujur. Kerahasiaan identitas dapat Anda aktifkan melalui fitur anonim.</p>
                <hr>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Laporan</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Ancaman kekerasan emosional" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kronologi Kejadian</label>
                        <textarea name="isi_laporan" class="form-control" rows="6" placeholder="Ceritakan detail kejadian secara jelas..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Unggah Bukti (Foto/Tangkapan Layar)</label>
                        <input type="file" name="foto" class="form-control" accept="image/png, image/jpeg, image/jpg">
                        <div class="form-text text-danger">*Hanya format JPG, JPEG, atau PNG yang diperbolehkan.</div>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_anonim" id="switchAnonim">
                        <label class="form-check-label fw-bold" for="switchAnonim">Lapor Sebagai Anonim</label>
                        <div class="small text-muted">Jika diaktifkan, nama Anda tidak akan muncul di panel Satgas.</div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="kirim_laporan" class="btn btn-umc btn-lg shadow-sm">Kirim Laporan Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>