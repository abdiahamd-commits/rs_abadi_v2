<?php
include __DIR__ . '/../../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM pasien WHERE id_pasien='$id'");

header("Location: index.php");
?>