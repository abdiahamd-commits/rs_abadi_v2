<?php 
include __DIR__ . '/../config/koneksi.php';

if (isset($_POST['simpan'])) {

    mysqli_query($conn, "
    INSERT INTO resep 
    (
        id_rekam,
        id_obat,
        dosis
    )
    VALUES 
    (
        '$_POST[id_rekam]',
        '$_POST[id_obat]',
        '$_POST[dosis]'
    )
    ");

    $success = "Resep berhasil ditambahkan!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Input Resep Obat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="custom-card">

        <h2 class="page-title mb-4">
            💊 Input Resep Obat
        </h2>

        <?php if(isset($success)) { ?>

            <div class="alert alert-success">

                <?= $success ?>

            </div>

        <?php } ?>

        <form method="POST">

            <!-- REKAM MEDIS -->
            <div class="mb-3">

                <label class="form-label">
                    Pilih Rekam Medis
                </label>

                <select name="id_rekam"
                        class="form-control"
                        required>

                    <option value="">
                        -- Pilih Pasien --
                    </option>

                    <?php
                    $rekam = mysqli_query($conn, "
                        SELECT rekam_medis.*, pasien.nama_pasien 
                        FROM rekam_medis
                        JOIN pasien 
                        ON rekam_medis.id_pasien = pasien.id_pasien
                    ");

                    while ($r = mysqli_fetch_assoc($rekam)) {
                    ?>

                    <option value="<?= $r['id_rekam'] ?>">

                        <?= $r['nama_pasien'] ?> - <?= $r['tanggal'] ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <!-- OBAT -->
            <div class="mb-3">

                <label class="form-label">
                    Pilih Obat
                </label>

                <select name="id_obat"
                        class="form-control"
                        required>

                    <option value="">
                        -- Pilih Obat --
                    </option>

                    <?php
                    $obat = mysqli_query($conn, "SELECT * FROM obat");

                    while ($o = mysqli_fetch_assoc($obat)) {
                    ?>

                    <option value="<?= $o['id_obat'] ?>">

                        <?= $o['nama_obat'] ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <!-- DOSIS -->
            <div class="mb-4">

                <label class="form-label">
                    Dosis
                </label>

                <input type="text"
                       name="dosis"
                       class="form-control"
                       placeholder="Contoh: 3x sehari"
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