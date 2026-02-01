<?php
include 'config.php';
session_start();

// Pastikan hanya Satgas yang bisa akses
if ($_SESSION['role'] != 'satgas') { header("Location: index.php"); exit(); }

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    $query = "UPDATE laporan SET status='$status' WHERE id_laporan='$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: admin_satgas.php?msg=StatusBerhasil");
    }
}
?>