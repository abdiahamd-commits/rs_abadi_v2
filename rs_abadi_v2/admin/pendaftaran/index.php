<?php 
include __DIR__ . '/../../config/koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pendaftaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="custom-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="page-title">
                📝 Data Pendaftaran
            </h2>

        </div>

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Nama Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Keluhan</th>

                </tr>

            </thead>

            <tbody>

            <?php
            $no = 1;

            $data = mysqli_query($conn, "
                SELECT pendaftaran.*, pasien.nama_pasien, dokter.nama_dokter 
                FROM pendaftaran
                JOIN pasien 
                ON pendaftaran.id_pasien = pasien.id_pasien
                JOIN dokter 
                ON pendaftaran.id_dokter = dokter.id_dokter
            ");

            while ($d = mysqli_fetch_assoc($data)) {
            ?>

            <tr>

                <td><?= $no++ ?></td>

                <td><?= $d['nama_pasien'] ?></td>

                <td><?= $d['nama_dokter'] ?></td>

                <td><?= $d['tanggal_kunjungan'] ?></td>

                <td><?= $d['keluhan'] ?></td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>