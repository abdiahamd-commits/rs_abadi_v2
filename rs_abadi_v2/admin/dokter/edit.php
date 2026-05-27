<?php
include __DIR__ . '/../../config/koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "
SELECT * FROM dokter 
WHERE id_dokter='$id'
");

$d = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    mysqli_query($conn, "
    UPDATE dokter SET

    nama_dokter='$_POST[nama]',
    spesialis='$_POST[spesialis]',
    jadwal='$_POST[jadwal]'

    WHERE id_dokter='$id'
    ");

    $success = "Data dokter berhasil diupdate!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Dokter</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../../assets/css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="custom-card">

        <h2 class="page-title mb-4">
            ✏️ Edit Dokter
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
                       value="<?= $d['nama_dokter'] ?>"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Spesialis
                </label>

                <input type="text"
                       name="spesialis"
                       class="form-control"
                       value="<?= $d['spesialis'] ?>"
                       required>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Jadwal
                </label>

                <input type="text"
                       name="jadwal"
                       class="form-control"
                       value="<?= $d['jadwal'] ?>"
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