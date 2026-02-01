<?php
include 'config.php';
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: index.php");
    exit();
}

$hasil_skor = null;
if (isset($_POST['submit_assessment'])) {
    $hasil_skor = array_sum($_POST['skor']);
}

$pertanyaan = [
    "Machiavellianism (Manipulasi)" => [
        "Pasangan saya sering menggunakan taktik untuk mengontrol atau memanipulasi saya.",
        "Pasangan saya lebih mementingkan kepentingan pribadinya daripada hubungan kami.",
        "Pasangan saya sering berbohong atau menyembunyikan informasi."
    ],
    "Narcissism (Egosentrisme)" => [
        "Pasangan saya selalu merasa dirinya yang paling benar.",
        "Saya merasa diabaikan karena pasangan saya terlalu fokus pada dirinya sendiri.",
        "Pasangan saya mengharapkan pujian terus-menerus."
    ],
    "Psychopathy (Kurang Empati)" => [
        "Pasangan saya tidak peduli dengan perasaan saya saat kesulitan.",
        "Pasangan saya tidak merasa bersalah saat menyakiti saya.",
        "Pasangan saya tidak menunjukkan empati."
    ],
    "Kesimpulan" => [
        "Hubungan ini membuat saya merasa tertekan dan tidak bahagia."
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Assessment - UMC Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-umc { background-color: #dc3545; }
        .text-umc { color: #dc3545; }
        .btn-umc { background-color: #dc3545; color: white; }
        .btn-umc:hover { background-color: #a71d2a; color: white; }
        .card-header-umc { background-color: #dc3545; color: white; border-radius: 15px 15px 0 0 !important; }
        .form-check-input:checked { background-color: #dc3545; border-color: #dc3545; }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark navbar-umc mb-4 shadow-sm">
    <div class="container">
        <a href="dashboard.php" class="navbar-brand fw-bold">← Kembali ke Dashboard</a>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-9">

            <?php if ($hasil_skor): 
                if ($hasil_skor >= 31) { $kat = "TINGGI"; $clr = "danger"; }
                elseif ($hasil_skor >= 21) { $kat = "SEDANG"; $clr = "warning text-dark"; }
                else { $kat = "RENDAH"; $clr = "success"; }
            ?>
                <div class="card shadow border-0 text-center p-5 mb-4">
                    <h4 class="text-muted">Skor Akumulasi:</h4>
                    <h1 class="display-1 fw-bold text-<?= ($hasil_skor >= 31) ? 'danger' : (($hasil_skor >= 21) ? 'warning' : 'success'); ?>"><?= $hasil_skor; ?></h1>
                    <div><span class="badge bg-<?= ($hasil_skor >= 31) ? 'danger' : (($hasil_skor >= 21) ? 'warning text-dark' : 'success'); ?> fs-4 p-3">RISIKO <?= $kat; ?></span></div>
                    <p class="mt-4 lead">
                        <?php if($hasil_skor >= 31) echo "Hubungan Anda sangat toksik. Segera lapor ke Satgas PPKS.";
                              elseif($hasil_skor >= 21) echo "Hubungan Anda menunjukkan gejala tidak sehat.";
                              else echo "Hubungan Anda cenderung sehat."; ?>
                    </p>
                    <div class="mt-4">
                        <a href="lapor.php" class="btn btn-umc btn-lg">Lapor Sekarang</a>
                        <a href="assessment.php" class="btn btn-light btn-lg">Ulangi Tes</a>
                    </div>
                </div>
            <?php else: ?>

                <div class="card shadow border-0">
                    <div class="card-header card-header-umc p-4 text-center">
                        <h2 class="fw-bold mb-0">Self-Assessment</h2>
                        <p class="mb-0 opacity-75">Gunakan skala 1 (Sangat Tidak Setuju) - 5 (Sangat Setuju)</p>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST">
                            <?php $idx = 0; foreach ($pertanyaan as $judul => $sub): ?>
                                <h5 class="fw-bold mt-4 text-umc border-bottom pb-2"><?= $judul; ?></h5>
                                <?php foreach ($sub as $q): ?>
                                    <div class="mb-4 p-3 bg-white border rounded">
                                        <label class="d-block mb-3 fw-semibold"><?= ($idx+1) . ". " . $q; ?></label>
                                        <div class="d-flex justify-content-between px-md-5">
                                            <span class="small text-muted">1</span>
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <div class="text-center">
                                                    <input type="radio" name="skor[<?= $idx; ?>]" value="<?= $i; ?>" required class="form-check-input">
                                                    <div class="small text-muted"><?= $i; ?></div>
                                                </div>
                                            <?php endfor; ?>
                                            <span class="small text-muted">5</span>
                                        </div>
                                    </div>
                                <?php $idx++; endforeach; ?>
                            <?php endforeach; ?>
                            <button type="submit" name="submit_assessment" class="btn btn-umc w-100 btn-lg shadow-sm mt-4">CEK HASIL SKOR</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
</body>
</html>