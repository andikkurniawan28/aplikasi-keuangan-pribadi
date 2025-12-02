<?php
include('db.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/513/513899.png">
    <title>Aplikasi Keuangan Pribadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .page-container {
            margin: 40px auto;
            /* atas-bawah 40px, kiri-kanan auto (tengah) */
            padding: 0 20px;
            /* jarak kanan-kiri seragam */
            max-width: 1100px;
            /* opsional supaya lebar halaman konsisten */
        }
    </style>

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">

            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="https://cdn-icons-png.flaticon.com/512/513/513899.png"
                    alt="logo"
                    style="width:24px; height:24px; margin-right:8px;">
                AKP
            </a>

            <!-- Tombol Hamburger Mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="master_akun.php">Master Akun</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="transaksi.php">Transaksi</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="laporan_rekap_per_bulan.php">Laporan Rekap per Bulan</a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>