<?php
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Rumkit - Sistem Informasi Rumah Sakit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/rs_abadi_v2/assets/css/style.css">
</head>
<body>
  <?php require __DIR__ . '/_layout/navbar.php'; ?>

  <header class="py-4" style="background:linear-gradient(135deg,#dbeafe,#ffffff);">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <h1 class="page-title display-5 fw-bold">Rumkit (Rumah Sakit)</h1>
          <p class="lead text-secondary mb-4">Pelayanan kesehatan modern, pendaftaran online, dan informasi dokter & layanan.</p>
          <div class="d-flex flex-wrap gap-2">
            <a href="/rs_abadi_v2/pasien/daftar.php" class="btn btn-modern">Daftar Berobat Online</a>
            <a href="/rs_abadi_v2/kontak.php" class="btn btn-outline-primary">Hubungi Kami</a>
          </div>
        </div>

        <div class="col-lg-6">
          <div id="rumkitCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner rounded-4 overflow-hidden shadow-sm">
              <div class="carousel-item active" style="background:#0d6efd; min-height:260px;">
                <div class="p-4 h-100 d-flex align-items-end">
                  <div class="text-white">
                    <div class="fw-bold fs-4">Banner / Slider 1</div>
                    <div>Informasi layanan unggulan & akses cepat.</div>
                  </div>
                </div>
              </div>
              <div class="carousel-item" style="background:#198754; min-height:260px;">
                <div class="p-4 h-100 d-flex align-items-end">
                  <div class="text-white">
                    <div class="fw-bold fs-4">Banner / Slider 2</div>
                    <div>Pendaftaran online dan jadwal dokter.</div>
                  </div>
                </div>
              </div>
              <div class="carousel-item" style="background:#dc3545; min-height:260px;">
                <div class="p-4 h-100 d-flex align-items-end">
                  <div class="text-white">
                    <div class="fw-bold fs-4">Banner / Slider 3</div>
                    <div>Layanan IGD & akses darurat.</div>
                  </div>
                </div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#rumkitCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#rumkitCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </header>

  <main>
    <section class="py-5">
      <div class="container">
        <h2 class="page-title mb-4">Info Cepat</h2>
        <div class="row g-3">
          <div class="col-md-6 col-lg-3"><div class="custom-card h-100"><h5>IGD</h5><p class="text-secondary mb-0">Buka 24 jam</p></div></div>
          <div class="col-md-6 col-lg-3"><div class="custom-card h-100"><h5>Kontak</h5><p class="text-secondary mb-0">Telp/WA: 0812-3456-7890</p></div></div>
          <div class="col-md-6 col-lg-3"><div class="custom-card h-100"><h5>Jadwal Dokter</h5><p class="text-secondary mb-0">Lihat daftar dokter & jadwal praktik</p></div></div>
          <div class="col-md-6 col-lg-3"><div class="custom-card h-100"><h5>Daftar Online</h5><p class="text-secondary mb-0">Pendaftaran pasien secara online</p></div></div>
          <div class="col-md-6 col-lg-3"><div class="custom-card h-100"><h5>Layanan</h5><p class="text-secondary mb-0">Poli Umum, Poli Gigi, dll (contoh)</p></div></div>
          <div class="col-md-6 col-lg-3"><div class="custom-card h-100"><h5>Akses Darurat</h5><p class="text-secondary mb-0">Hubungi IGD untuk kondisi darurat</p></div></div>
        </div>
      </div>
    </section>

    <section class="py-4" style="background:#ffffff;">
      <div class="container">
        <h2 class="page-title mb-3">Layanan Unggulan</h2>
        <div class="row g-3">
          <div class="col-md-4"><div class="custom-card"><h5>Rawat Jalan</h5><p class="text-secondary mb-0">Konsultasi dokter sesuai poli.</p></div></div>
          <div class="col-md-4"><div class="custom-card"><h5>IGD 24 Jam</h5><p class="text-secondary mb-0">Penanganan awal untuk kondisi darurat.</p></div></div>
          <div class="col-md-4"><div class="custom-card"><h5>Layanan Online</h5><p class="text-secondary mb-0">Daftar online & informasi dokter.</p></div></div>
        </div>
      </div>
    </section>

    <section class="py-5">
      <div class="container">
        <h2 class="page-title mb-4">Lokasi / Alamat</h2>
        <div class="custom-card">
          <div class="row g-4 align-items-start">
            <div class="col-lg-6">
              <h5 class="fw-bold">RS Rumkit</h5>
              <p class="text-secondary mb-1">Jl. Contoh No. 123, Kota Anda</p>
              <p class="text-secondary mb-0">Kecamatan ... - Provinsi ...</p>
            </div>
            <div class="col-lg-6">
              <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm">
                <iframe title="peta" src="https://www.google.com/maps?q=Indonesia&output=embed" style="border:0" allowfullscreen></iframe>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="py-4" style="background:#f8fafc;">
    <div class="container text-center text-secondary">© <?php echo date('Y'); ?> Rumkit - Sistem Informasi Rumah Sakit</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

