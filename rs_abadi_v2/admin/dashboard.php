<?php
session_start();

include __DIR__ . '/../config/koneksi.php';

$dokter = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM dokter"));

$pasien = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pasien"));

$pendaftaran = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pendaftaran"));

$resep = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM resep"));

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

*{
    font-family: 'Segoe UI', sans-serif;
}

body{
    background: linear-gradient(135deg, #eef7fb, #ffffff);
    min-height: 100vh;
}

/* NAVBAR */
.navbar-custom{
    background: linear-gradient(90deg, #1e88e5, #4fc3f7);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.navbar-brand{
    color: white !important;
    font-size: 24px;
    font-weight: bold;
}

.logout-btn{
    border-radius: 12px;
    transition: 0.3s;
}

.logout-btn:hover{
    transform: translateY(-2px);
}

/* TITLE */
.title{
    color: #1565c0;
    font-weight: bold;
    animation: fadeDown 0.8s ease;
}

/* CARD */
.dashboard-card{
    border: none;
    border-radius: 22px;
    background: white;
    transition: 0.35s ease;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    overflow: hidden;
    animation: fadeUp 0.8s ease;
    border-top: 5px solid #4fc3f7;
}

.dashboard-card:hover{
    transform: translateY(-8px);
    box-shadow: 0 20px 35px rgba(0,0,0,0.12);
}

.card-body{
    padding: 28px;
}

.card-title{
    color: #1976d2;
    font-size: 23px;
    font-weight: bold;
}

.card-text{
    color: #555;
}

/* BUTTON */
.btn-modern{
    background: linear-gradient(90deg, #29b6f6, #4fc3f7);
    border: none;
    color: white !important;
    border-radius: 12px;
    padding: 10px 22px;
    font-weight: bold;
    transition: 0.3s;
    text-decoration: none;
}

.btn-modern:hover{
    transform: scale(1.05);
}

/* ANIMATION */
@keyframes fadeUp{
    from{
        opacity: 0;
        transform: translateY(30px);
    }
    to{
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeDown{
    from{
        opacity: 0;
        transform: translateY(-20px);
    }
    to{
        opacity: 1;
        transform: translateY(0);
    }
}

</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom p-3">
    <div class="container-fluid">

        <span class="navbar-brand">
            🏥 RS Abadi V2
        </span>

        <a href="../logout.php" class="btn btn-light logout-btn">
            Logout
        </a>

    </div>
</nav>

<div class="container py-5">

    <h1 class="title mb-5 text-center">
        Dashboard Admin
    </h1>

    <div class="row mb-4">

    <div class="col-md-3 mb-3">

        <div class="dashboard-card text-center p-4">

            <h1>👨‍⚕️</h1>

            <h2><?= $dokter ?></h2>

            <p>Total Dokter</p>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="dashboard-card text-center p-4">

            <h1>🤒</h1>

            <h2><?= $pasien ?></h2>

            <p>Total Pasien</p>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="dashboard-card text-center p-4">

            <h1>📝</h1>

            <h2><?= $pendaftaran ?></h2>

            <p>Total Pendaftaran</p>

        </div>

    </div>

    <div class="col-md-3 mb-3">

        <div class="dashboard-card text-center p-4">

            <h1>💊</h1>

            <h2><?= $resep ?></h2>

            <p>Total Resep</p>

        </div>

    </div>

</div>  

<div class="custom-card mt-4">

    <h4 class="mb-4 page-title">
        Statistik Rumah Sakit
    </h4>

    <canvas id="myChart"></canvas>

</div>

    <div class="row g-4">

        <!-- DOKTER -->
        <div class="col-md-4">
            <div class="card dashboard-card h-100">
                <div class="card-body">
                    <h3 class="card-title">👨‍⚕️ Dokter</h3>
                    <p class="card-text">
                        Kelola data dokter rumah sakit.
                    </p>

                    <a href="dokter/index.php" class="btn btn-light btn-modern">
                        Buka
                    </a>
                </div>
            </div>
        </div>

        <!-- PASIEN -->
        <div class="col-md-4">
            <div class="card dashboard-card h-100">
                <div class="card-body">
                    <h3 class="card-title">🤒 Pasien</h3>
                    <p class="card-text">
                        Kelola data pasien rumah sakit.
                    </p>

                    <a href="pasien/index.php" class="btn btn-light btn-modern">
                        Buka
                    </a>
                </div>
            </div>
        </div>

        <!-- PENDAFTARAN -->
        <div class="col-md-4">
            <div class="card dashboard-card h-100">
                <div class="card-body">
                    <h3 class="card-title">📝 Pendaftaran</h3>
                    <p class="card-text">
                        Kelola data pendaftaran pasien.
                    </p>

                    <a href="pendaftaran/index.php" class="btn btn-light btn-modern">
                        Buka
                    </a>
                </div>
            </div>
        </div>

        <!-- REKAM MEDIS -->
        <div class="col-md-4">
            <div class="card dashboard-card h-100">
                <div class="card-body">
                    <h3 class="card-title">🩺 Rekam Medis</h3>
                    <p class="card-text">
                        Riwayat pemeriksaan pasien.
                    </p>

                    <a href="rekam_medis/index.php" class="btn btn-light btn-modern">
                        Buka
                    </a>
                </div>
            </div>
        </div>

        <!-- RESEP -->
        <div class="col-md-4">
            <div class="card dashboard-card h-100">
                <div class="card-body">
                    <h3 class="card-title">💊 Resep</h3>
                    <p class="card-text">
                        Kelola resep obat pasien.
                    </p>

                    <a href="resep/index.php" class="btn btn-light btn-modern">
                        Buka
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

</div>

<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'Dokter',
            'Pasien',
            'Pendaftaran',
            'Resep'
        ],

        datasets: [{

            label: 'Jumlah Data',

            data: [
                <?= $dokter ?>,
                <?= $pasien ?>,
                <?= $pendaftaran ?>,
                <?= $resep ?>
            ],

            borderRadius: 10

        }]
    }

});

</script>

</body>
</html>

</body>
</html>
