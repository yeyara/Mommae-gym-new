<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Speed Rent</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="sidebar">
        <h2 class="brand">🚗 SPEED RENT</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="#">Data Mobil</a>
        <a href="#">Pelanggan</a>
        <a href="#">Transaksi</a>
        <a href="#">Laporan</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="content">
        <div class="header">
            <h2>Dashboard Admin</h2>
            <p>Halo, <?= $_SESSION['admin']; ?> 👋</p>
        </div>

        <div class="cards">
            <div class="card">Total Mobil</div>
            <div class="card">Mobil Tersedia</div>
            <div class="card">Transaksi Hari Ini</div>
            <div class="card">Pendapatan Bulan Ini</div>
        </div>
    </div>
</body>
</html>
