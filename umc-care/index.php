<?php
include 'config.php';
session_start();

if (isset($_POST['login'])) {
    $nim_nip = mysqli_real_escape_string($conn, $_POST['nim_nip']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query mencari di kolom nim atau nip_nidn
    $query = "SELECT * FROM users WHERE (nim='$nim_nip' OR nip_nidn='$nim_nip') AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['nama'] = $row['nama'];
        $_SESSION['role'] = $row['role'];

        if ($row['role'] == 'satgas') {
            header("Location: admin_satgas.php");
        } else {
            header("Location: dashboard.php");
        }
    } else {
        $error = "NIM/NIP atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login UMC-Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #dc3545, #a71d2a); height: 100vh; display: flex; align-items: center; }
        .card { border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); border: none; }
        .btn-umc { background-color: #dc3545; color: white; border: none; }
        .btn-umc:hover { background-color: #a71d2a; color: white; }
        .text-umc { color: #dc3545 !important; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-umc">UMC-Care</h2>
                    <small class="text-muted"></small>
                </div>
                <?php if(isset($error)) echo "<div class='alert alert-danger py-2 small'>$error</div>"; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">NIM / NIP</label>
                        <input type="text" name="nim_nip" class="form-control" placeholder="Masukkan Nomor Identitas" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="******" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-umc w-100 py-2">MASUK</button>
                    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
                </form>
                <div class="text-center mt-4">
                    <p class="small text-muted">© 2026 Universitas Muhammadiyah Cirebon</p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>