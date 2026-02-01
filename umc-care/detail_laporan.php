<?php
include 'config.php';
session_start();

// --- 1. CEK APAKAH ID MASUK KE SINI ---
if (!isset($_GET['id'])) {
    die("ERROR: ID tidak terdeteksi di URL. Pastikan di browser ada tulisan ?id=angka");
}

$id_lapor = $_GET['id'];

// --- 2. CEK APAKAH QUERY JALAN ---
$query = "SELECT * FROM laporan WHERE id_laporan = '$id_lapor'";
$result = mysqli_query($conn, $query);

if (!$result) {
    // Kalau muncul tulisan ini, berarti nama kolom 'id_laporan' di database kamu SALAH
    die("ERROR SQL: " . mysqli_error($conn) . " <br>Saran: Cek di phpMyAdmin apakah kolomnya bernama 'id' atau 'id_laporan'?");
}

$data = mysqli_fetch_assoc($result);

// --- 3. CEK APAKAH DATA ADA DI DATABASE ---
if (!$data) {
    die("ERROR: Data ID $id_lapor ini tidak ada di tabel laporan. Klik kanan di dashboard -> reload.");
}

// Logika Simpan
if (isset($_POST['simpan'])) {
    $st = $_POST['status'];
    $cat = mysqli_real_escape_string($conn, $_POST['catatan']);
    mysqli_query($conn, "UPDATE laporan SET status='$st', catatan_satgas='$cat' WHERE id_laporan='$id_lapor'");
    echo "<script>alert('Berhasil!'); window.location='admin_satgas.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Penanganan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container">
        <div class="card p-4 shadow">
            <h3 class="text-danger">LAPORAN BERHASIL DITEMUKAN!</h3>
            <hr>
            <p><strong>Judul Kasus:</strong> <?= $data['judul'] ?></p>
            <p><strong>Status Saat Ini:</strong> <?= $data['status'] ?></p>
            
            <form method="POST" class="mt-4">
                <label>Ubah Status:</label>
                <select name="status" class="form-select mb-3">
                    <option value="PENDING" <?= $data['status']=='PENDING'?'selected':'' ?>>PENDING</option>
                    <option value="DIPROSES" <?= $data['status']=='DIPROSES'?'selected':'' ?>>DIPROSES</option>
                    <option value="SELESAI" <?= $data['status']=='SELESAI'?'selected':'' ?>>SELESAI</option>
                </select>
                <label>Catatan Satgas:</label>
                <textarea name="catatan" class="form-control mb-3" rows="4"><?= $data['catatan_satgas'] ?></textarea>
                <button type="submit" name="simpan" class="btn btn-success w-100">SIMPAN PERUBAHAN</button>
            </form>
            <br>
            <a href="admin_satgas.php" class="btn btn-link">Kembali</a>
        </div>
    </div>
</body>
</html>