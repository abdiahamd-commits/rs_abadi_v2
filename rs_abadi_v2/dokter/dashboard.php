<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != 'dokter') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Dokter</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

    body{
        background: linear-gradient(135deg, #eef7fb, #ffffff);
        min-height: 100vh;
    }

    .dashboard-card{
        border: none;
        border-radius: 20px;
        transition: 0.3s;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .dashboard-card:hover{
        transform: translateY(-6px);
    }

    .icon-box{
        font-size: 50px;
    }

    </style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom p-3">

    <div class="container-fluid">

        <span class="navbar-brand">
            🏥 Dashboard Dokter
        </span>

        <a href="../logout.php" class="btn btn-light">
            Logout
        </a>

    </div>

</nav>

<div class="container py-5">

    <h1 class="title text-center mb-5">
        Selamat Datang, Dokter 👨‍⚕️
    </h1>

    <div class="row g-4">

        <!-- REKAM MEDIS -->
        <div class="col-md-6">

            <div class="card dashboard-card h-100">

                <div class="card-body text-center">

                    <div class="icon-box mb-3">
                        🩺
                    </div>

                    <h3 class="card-title">
                        Rekam Medis
                    </h3>

                    <p class="card-text">
                        Input dan kelola rekam medis pasien.
                    </p>

                    <a href="rekam_medis.php"
                       class="btn btn-modern">

                        Buka

                    </a>

                </div>

            </div>

        </div>

        <!-- RESEP -->
        <div class="col-md-6">

            <div class="card dashboard-card h-100">

                <div class="card-body text-center">

                    <div class="icon-box mb-3">
                        💊
                    </div>

                    <h3 class="card-title">
                        Resep Obat
                    </h3>

                    <p class="card-text">
                        Input resep obat pasien.
                    </p>

                    <a href="resep.php"
                       class="btn btn-modern">

                        Buka

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>