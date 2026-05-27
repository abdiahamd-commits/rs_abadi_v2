<?php
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang Kami - Rumkit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/rs_abadi_v2/assets/css/style.css">
</head>
<body>
  <?php require __DIR__ . '/_layout/navbar.php'; ?>

  <main class="py-5">
    <div class="container">
      <h1 class="page-title mb-4">Tentang Kami</h1>

      <div class="row g-4">
        <div class="col-lg-4">
          <div class="custom-card">
            <h4 class="fw-bold">Sejarah Rumah Sakit</h4>  
            <p class="text-secondary mb-0">
              RS Abadi V2 berkomitmen memberikan layanan kesehatan berkualitas sejak
              tahun 1945
            </p>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="custom-card">
            <h4 class="fw-bold">Visi</h4>
            <p class="text-secondary mb-0">
              Menjadi rumah sakit pilihan utama masyarakat dengan layanan aman, cepat, dan humanis.
            </p>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="custom-card">
            <h4 class="fw-bold">Misi</h4>
            <ul class="text-secondary mb-0">
              <li>Memberikan pelayanan prima kepada pasien.</li>
              <li>Meningkatkan kompetensi tenaga kesehatan.</li>
              <li>Menerapkan tata kelola yang transparan dan akuntabel.</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="mt-4">
        <div class="custom-card">
          <h4 class="fw-bold mb-3">Struktur Organisasi</h4>
          <p class="text-secondary mb-3">
            Anda bisa menampilkan struktur organisasi dalam bentuk gambar/diagram. (Untuk demo: placeholder.)
          </p>
          <div class="text-center py-4" style="background:#f8fafc;border-radius:16px;">
            <div class="fw-bold">[Diagram Struktur Organisasi]</div>
            <div class="text-secondary">(Tambahkan gambar struktur di sini)</div>
          </div>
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

