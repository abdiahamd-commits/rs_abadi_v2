<?php
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kontak - Rumkit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/rs_abadi_v2/assets/css/style.css">
</head>
<body>
  <?php require __DIR__ . '/_layout/navbar.php'; ?>

  <main class="py-5">
    <div class="container">
      <h1 class="page-title mb-4">Kontak</h1>

      <div class="row g-4">
        <div class="col-lg-5">
          <div class="custom-card h-100">
            <h5 class="fw-bold">Informasi Kontak</h5>
            <div class="text-secondary">Telp/WA: <b>0812-3456-7890</b></div>
            <div class="text-secondary mt-2">Email: <b>info@rumkit.com</b></div>
            <div class="text-secondary mt-2">IGD: <b>0800-0000</b></div>
            <hr />
            <h5 class="fw-bold">Alamat</h5>
            <div class="text-secondary">
              Jl. Contoh No. 123, Kota Anda<br/>
              Kecamatan ... - Provinsi ...
            </div>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="custom-card">
            <h5 class="fw-bold mb-3">Lokasi</h5>
            <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm">
              <iframe title="peta" src="https://www.google.com/maps?q=Indonesia&output=embed" style="border:0" allowfullscreen></iframe>
            </div>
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

