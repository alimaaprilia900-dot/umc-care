<?php
include 'config.php';

if (isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Password diacak biar aman
    $role = 'mahasiswa'; // Default user baru adalah mahasiswa

    // Cek apakah email sudah terdaftar
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Email sudah terdaftar!');</script>";
    } else {
        $query = "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password', '$role')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='index.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi - UMC Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #dc3545 0%, #8b0000 100%); min-height: 100vh; display: flex; align-items: center; }
        .card-register { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
        .btn-register { background: #dc3545; border: none; padding: 12px; border-radius: 12px; font-weight: 600; color: white; transition: 0.3s; }
        .btn-register:hover { background: #a71d2a; transform: translateY(-2px); }
        .form-control { border-radius: 10px; padding: 12px; background: #f8f9fa; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-register p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-danger">Buat Akun Baru</h3>
                        <p class="text-muted small">Bergabunglah dengan komunitas aman UMC-Care</p>
                    </div>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Kampus / Umum</label>
                            <input type="email" name="email" class="form-control" placeholder="" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="" required>
                        </div>
                        <button type="submit" name="register" class="btn btn-register w-100 shadow-sm mb-3">Daftar Sekarang</button>
                        <div class="text-center">
                            <small class="text-muted">Sudah punya akun? <a href="index.php" class="text-danger fw-bold text-decoration-none">Login di sini</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>