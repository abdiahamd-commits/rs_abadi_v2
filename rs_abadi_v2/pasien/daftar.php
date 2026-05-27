<?php 
include __DIR__ . '/../config/koneksi.php';

if (isset($_POST['daftar'])) {

    // Input requirement: NIK, nama, alamat, umur, keluhan
    $nik        = mysqli_real_escape_string($conn, $_POST['nik'] ?? '');
    $nama       = mysqli_real_escape_string($conn, $_POST['nama_pasien'] ?? '');
    $alamat     = mysqli_real_escape_string($conn, $_POST['alamat'] ?? '');
    $umur       = (int)($_POST['umur'] ?? 0);
    $id_dokter   = (int)($_POST['id_dokter'] ?? 0);
    $tanggal    = mysqli_real_escape_string($conn, $_POST['tanggal'] ?? '');
    $keluhan    = mysqli_real_escape_string($conn, $_POST['keluhan'] ?? '');

    // Ambil / buat data pasien berdasarkan NIK
    $id_pasien = null;

    if ($nik !== '') {
        $q = mysqli_query($conn, "SELECT id_pasien FROM pasien WHERE nik='$nik' LIMIT 1");
        if ($q && mysqli_num_rows($q) > 0) {
            $r = mysqli_fetch_assoc($q);
            $id_pasien = (int)$r['id_pasien'];
        }
    }

    if (!$id_pasien) {
        mysqli_query($conn, "
            INSERT INTO pasien (nik, nama_pasien, alamat, umur)
            VALUES ('$nik','$nama','$alamat','$umur')
        ");
        $id_pasien = (int)mysqli_insert_id($conn);
    }

    if ($id_pasien && $id_dokter) {
        $q2 = mysqli_query($conn, "
            INSERT INTO pendaftaran (id_pasien, id_dokter, tanggal_kunjungan, keluhan)
            VALUES ('$id_pasien','$id_dokter','$tanggal','$keluhan')
        ");

        if(!$q2){
            $error = "Gagal menyimpan pendaftaran: " . mysqli_error($conn);
        } else {
            $success = "Pendaftaran berhasil dilakukan!";
        }
    } else {
        $error = "Data pendaftaran tidak lengkap.";
    }


}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pendaftaran Pasien</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="custom-card">

        <h2 class="page-title mb-4">
            📝 Pendaftaran Pasien
        </h2>

        <?php if(isset($success)) { ?>

            <div class="alert alert-success">

                <?= $success ?>

            </div>

        <?php } ?>

        <?php if(isset($error)) { ?>
            <div class="alert alert-danger">
                <?= $error ?>
            </div>
        <?php } ?>


        <form method="POST">

            <!-- PASIEN (Input sesuai requirement) -->
            <div class="mb-3">
                <label class="form-label">NIK</label>
                <input type="text" name="nik" class="form-control" placeholder="Masukkan NIK" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Pasien</label>
                <input type="text" name="nama_pasien" class="form-control" placeholder="Masukkan nama" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Umur</label>
                <input type="number" name="umur" class="form-control" min="0" max="150" placeholder="Masukkan umur" required>
            </div>

            <!-- DOKTER -->
            <div class="mb-3">
                <label class="form-label">Pilih Dokter</label>
                <select name="id_dokter" class="form-control" required>
                    <option value="">-- Pilih Dokter --</option>
                    <?php
                    $dokter = mysqli_query($conn, "SELECT * FROM dokter");
                    while ($d = mysqli_fetch_assoc($dokter)) {
                    ?>
                    <option value="<?= $d['id_dokter'] ?>"><?= $d['nama_dokter'] ?></option>
                    <?php } ?>
                </select>
            </div>


            <!-- TANGGAL -->
            <div class="mb-3">

                <label class="form-label">
                    Tanggal Kunjungan
                </label>

                <input type="date"
                       name="tanggal"
                       class="form-control"
                       required>

            </div>

            <!-- KELUHAN -->
            <div class="mb-4">

                <label class="form-label">
                    Keluhan
                </label>

                <textarea name="keluhan"
                          class="form-control"
                          rows="4"
                          placeholder="Masukkan keluhan pasien..."
                          required></textarea>

            </div>

            <button type="submit"
                    name="daftar"
                    class="btn btn-modern">

                Daftar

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