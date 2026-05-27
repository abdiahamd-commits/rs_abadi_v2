<?php
include __DIR__ . '/../../config/koneksi.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

$query = mysqli_query($conn, "
SELECT * FROM pasien
WHERE nama_pasien LIKE '%$search%'
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

body{
    background: #f4f9fc;
    font-family: 'Segoe UI', sans-serif;
}

.page-title{
    color: #1976d2;
    font-weight: bold;
}

.custom-card{
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    animation: fadeUp 0.6s ease;
}

.btn-modern{
    background: linear-gradient(90deg, #29b6f6, #4fc3f7);
    border: none;
    color: white;
    border-radius: 10px;
    padding: 10px 18px;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
}

.btn-modern:hover{
    transform: scale(1.05);
    color: white;
}

.table{
    border-radius: 15px;
    overflow: hidden;
}

.table thead{
    background: #29b6f6;
    color: white;
}

.table tbody tr:hover{
    background: #f1faff;
    transition: 0.3s;
}

.action-btn{
    padding: 6px 12px;
    border-radius: 8px;
    text-decoration: none;
    color: white;
    font-size: 14px;
}

.btn-edit{
    background: #43a047;
}

.btn-delete{
    background: #e53935;
}

@keyframes fadeUp{
    from{
        opacity: 0;
        transform: translateY(20px);
    }
    to{
        opacity: 1;
        transform: translateY(0);
    }
}

</style>

</head>
<body>
    
<div class="container mt-5">

    <div class="custom-card">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="page-title">
                Data Pasien
            </h2>

            <a href="tambah.php" class="btn-modern">
                + Tambah Pasien
            </a>

        </div>

        <form method="GET" class="mb-3">

    <div class="row">

        <div class="col-md-4">

            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama pasien...">

        </div>

        <div class="col-md-2">

            <button type="submit"
                    class="btn btn-modern">
                Cari
            </button>

        </div>

    </div>

</form>

        <table class="table table-bordered align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Umur</th>
                    <th>Aksi</th>
                </tr>
            </thead>

<tbody>

<?php
$no = 1;

while($row = mysqli_fetch_assoc($query)) {
?>

<tr>

    <td><?= $no++ ?></td>

    <td><?= $row['nik'] ?></td>

    <td><?= $row['nama_pasien'] ?></td>

    <td><?= $row['alamat'] ?></td>

    <td><?= $row['umur'] ?></td>

    <td>

        <a href="edit.php?id=<?= $row['id_pasien'] ?>"
           class="action-btn btn-edit">
           Edit
        </a>

        <a href="hapus.php?id=<?= $row['id_pasien'] ?>"
           class="action-btn btn-delete"
           onclick="return confirm('Yakin ingin menghapus?')">
           Hapus
        </a>

    </td>

</tr>

<?php } ?>

</tbody>

        </table>

    </div>

</div>

</body>
</html>