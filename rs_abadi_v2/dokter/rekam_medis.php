<?php 
include __DIR__ . '/../config/koneksi.php';

if (isset($_POST['simpan'])) {

    mysqli_query($conn, "
    INSERT INTO rekam_medis 
    (
        id_pasien,
        id_dokter,
        keluhan,
        diagnosa,
        tanggal
    )
    VALUES 
    (
        '$_POST[id_pasien]',
        '$_POST[id_dokter]',
        '$_POST[keluhan]',
        '$_POST[diagnosa]',
        '$_POST[tanggal]'
    )
    ");

    $success = "Rekam medis berhasil disimpan!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Input Rekam Medis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="custom-card">

        <h2 class="page-title mb-4">
            🩺 Input Rekam Medis
        </h2>

        <?php if(isset($success)) { ?>

            <div class="alert alert-success">

                <?= $success ?>

            </div>

        <?php } ?>

        <form method="POST">

            <!-- PASIEN -->
            <div class="mb-3">

                <label class="form-label">
                    Pilih Pasien
                </label>

                <select name="id_pasien"
                        class="form-control"
                        required>

                    <option value="">
                        -- Pilih Pasien --
                    </option>

                    <?php
                    $data = mysqli_query($conn, "
                        SELECT pendaftaran.*, pasien.nama_pasien 
                        FROM pendaftaran
                        JOIN pasien 
                        ON pendaftaran.id_pasien = pasien.id_pasien
                    ");

                    while ($d = mysqli_fetch_assoc($data)) {
                    ?>

                    <option value="<?= $d['id_pasien'] ?>">
                        <?= $d['nama_pasien'] ?>
                    </option>

                    <?php } ?>

                </select>

            </div>

            <!-- DOKTER -->
            <div class="mb-3">

                <label class="form-label">
                    Pilih Dokter
                </label>

                <select name="id_dokter"
                        class="form-control"
                        required>

                    <option value="">
                        -- Pilih Dokter --
                    </option>

                    <?php
                    $dokter = mysqli_query($conn, "SELECT * FROM dokter");

                    while ($d = mysqli_fetch_assoc($dokter)) {
                    ?>

                    <option value="<?= $d['id_dokter'] ?>">
                        <?= $d['nama_dokter'] ?>
                    </option>

                    <?php } ?>

                </select>

            </div>

            <!-- KELUHAN -->
            <div class="mb-3">

                <label class="form-label">
                    Keluhan
                </label>

                <textarea name="keluhan"
                          class="form-control"
                          rows="4"
                          required></textarea>

            </div>

            <!-- DIAGNOSA -->
            <div class="mb-3">

                <label class="form-label">
                    Diagnosa
                </label>

                <textarea name="diagnosa"
                          class="form-control"
                          rows="4"
                          required></textarea>

            </div>

            <!-- TANGGAL -->
            <div class="mb-4">

                <label class="form-label">
                    Tanggal Pemeriksaan
                </label>

                <input type="date"
                       name="tanggal"
                       class="form-control"
                       required>

            </div>

            <button type="submit"
                    name="simpan"
                    class="btn btn-modern">

                Simpan

            </button>

            <a href="dashboard.php"
               class="btn btn-secondary">

               Kembali

            </a>

        </form>

    </div>

</div>

</body>
</html>