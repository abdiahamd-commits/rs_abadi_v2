<?php
include __DIR__ . '/../../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "
SELECT * FROM pasien 
WHERE id_pasien='$id'
");

$p = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    mysqli_query($conn, "
    UPDATE pasien SET

    nik='$_POST[nik]',
    nama_pasien='$_POST[nama]',
    alamat='$_POST[alamat]',
    umur='$_POST[umur]'

    WHERE id_pasien='$id'
    ");

    $success = "Data pasien berhasil diupdate!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Pasien</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="custom-card">

        <h2 class="page-title mb-4">
            ✏️ Edit Pasien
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
                       value="<?= $p['nik'] ?>"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Nama Pasien
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       value="<?= $p['nama_pasien'] ?>"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Alamat
                </label>

                <textarea name="alamat"
                          class="form-control"
                          rows="4"
                          required><?= $p['alamat'] ?></textarea>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Umur
                </label>

                <input type="number"
                       name="umur"
                       class="form-control"
                       value="<?= $p['umur'] ?>"
                       required>

            </div>

            <button type="submit"
                    name="update"
                    class="btn btn-modern">

                Update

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