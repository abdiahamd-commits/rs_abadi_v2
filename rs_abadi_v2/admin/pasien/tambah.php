<?php 
include __DIR__ . '/../../config/koneksi.php';

if (isset($_POST['simpan'])) {

    mysqli_query($conn, "
    INSERT INTO pasien 
    (nik, nama_pasien, alamat, umur) 
    VALUES 
    (
        '$_POST[nik]',
        '$_POST[nama]',
        '$_POST[alamat]',
        '$_POST[umur]'
    )
    ");

    $success = "Data pasien berhasil ditambahkan!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pasien</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="custom-card">

        <h2 class="page-title mb-4">
            🤒 Tambah Pasien
        </h2>

        <?php if(isset($success)) { ?>

            <div class="alert alert-success">

                <?= $success ?>

            </div>

        <?php } ?>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    NIK
                </label>

                <input type="text"
                       name="nik"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Nama Pasien
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Alamat
                </label>

                <textarea name="alamat"
                          class="form-control"
                          rows="4"
                          required></textarea>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Umur
                </label>

                <input type="number"
                       name="umur"
                       class="form-control"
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