<?php
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Layanan - Rumkit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/rs_abadi_v2/assets/css/style.css">
</head>
<body>
  <?php require __DIR__ . '/_layout/navbar.php'; ?>

  <main class="py-5">
    <div class="container">
      <h1 class="page-title mb-4">Layanan</h1>

      <div class="row g-4">
        <div class="col-md-6 col-lg-4"><div class="custom-card h-100"><h5 class="fw-bold">Rawat Jalan</h5><p class="text-secondary mb-0">Konsultasi dokter sesuai poli.</p></div></div>
        <div class="col-md-6 col-lg-4"><div class="custom-card h-100"><h5 class="fw-bold">Rawat Inap</h5><p class="text-secondary mb-0">Penanganan lanjutan bagi pasien yang membutuhkan.</p></div></div>
        <div class="col-md-6 col-lg-4"><div class="custom-card h-100"><h5 class="fw-bold">IGD 24 Jam</h5><p class="text-secondary mb-0">Layanan darurat untuk kondisi akut.</p></div></div>
        <div class="col-md-6 col-lg-4"><div class="custom-card h-100"><h5 class="fw-bold">Laboratorium</h5><p class="text-secondary mb-0">Pemeriksaan penunjang diagnosis.</p></div></div>
        <div class="col-md-6 col-lg-4"><div class="custom-card h-100"><h5 class="fw-bold">Radiologi</h5><p class="text-secondary mb-0">Pemeriksaan imaging sesuai kebutuhan klinis.</p></div></div>
        <div class="col-md-6 col-lg-4"><div class="custom-card h-100"><h5 class="fw-bold">Farmasi / Resep Obat</h5><p class="text-secondary mb-0">Layanan penyiapan obat berdasarkan resep dokter.</p></div></div>
      </div>

      <div class="mt-4">
        <div class="custom-card">
          <h5 class="fw-bold">Daftar Online</h5>
          <p class="text-secondary mb-3">Silakan lakukan pendaftaran online untuk memilih dokter dan tanggal kunjungan.</p>
          <a class="btn btn-modern" href="/rs_abadi_v2/pasien/daftar.php">Buka Pendaftaran Online</a>
        </div>
      </div>
    </div>
  </main>

  <footer class="py-4" style="background:#f8fafc;">
    <div class="container text-center text-secondary">© <?php echo date('Y'); ?> Rumkit</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

