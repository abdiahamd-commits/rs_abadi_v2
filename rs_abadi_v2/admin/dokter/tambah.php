<?php 
include __DIR__ . '/../../config/koneksi.php';

if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];
    $id_poli = $_POST['id_poli'];
    $spesialis = $_POST['spesialis'];
    $jadwal = $_POST['jadwal'];

    mysqli_query($conn, "
    INSERT INTO dokter 
    (nama_dokter, id_poli, spesialis, jadwal) 
    VALUES ('$nama','$id_poli','$spesialis','$jadwal')
    ");

    $success = "Data dokter berhasil ditambahkan!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Dokter</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="custom-card">

        <h2 class="page-title mb-4">
            👨‍⚕️ Tambah Dokter
        </h2>

        <?php if(isset($success)) { ?>

            <div class="alert alert-success">
                <?= $success ?>
            </div>

        <?php } ?>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Nama Dokter
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Poli
                </label>

                <select name="id_poli"
                        class="form-control"
                        required>

                    <option value="">
                        -- Pilih Poli --
                    </option>

                    <?php
                    $poli = mysqli_query($conn, "SELECT * FROM poli");

                    while ($p = mysqli_fetch_assoc($poli)) {
                    ?>

                    <option value="<?= $p['id_poli'] ?>">
                        <?= $p['nama_poli'] ?>
                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Spesialis
                </label>

                <input type="text"
                       name="spesialis"
                       class="form-control"
                       required>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Jadwal
                </label>

                <input type="text"
                       name="jadwal"
                       class="form-control"
                       placeholder="Contoh: Senin - Jumat"
                       required>

            </div>

            <button type="submit"
                    name="simpan"
                    class="btn btn-modern">

                Simpan

            </button>

            <a href="index.php"
               class="btn btn-secondary">

               Kembali

            </a>

        </form>

    </div>

</div>

</body>
</html>