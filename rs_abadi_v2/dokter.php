<?php
include __DIR__ . '/config/koneksi.php';
$query = mysqli_query($conn, "
  SELECT dokter.*, poli.nama_poli
  FROM dokter
  JOIN poli ON dokter.id_poli = poli.id_poli
  ORDER BY nama_dokter ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dokter - Rumkit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/rs_abadi_v2/assets/css/style.css">
</head>
<body>
  <?php require __DIR__ . '/_layout/navbar.php'; ?>

  <main class="py-5">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
        <h1 class="page-title mb-0">Daftar Dokter</h1>
        <a class="btn btn-modern" href="/rs_abadi_v2/pasien/daftar.php">Daftar Berobat Online</a>
      </div>

      <div class="row g-4">
        <?php if(mysqli_num_rows($query) === 0): ?>
          <div class="col-12"><div class="custom-card text-secondary">Data dokter belum tersedia.</div></div>
        <?php else: ?>
          <?php while($d = mysqli_fetch_assoc($query)): ?>
            <div class="col-md-6 col-lg-4">
              <div class="custom-card h-100">
                <div class="fw-bold fs-5">👨‍⚕️ <?php echo htmlspecialchars($d['nama_dokter']); ?></div>
                <div class="text-secondary">Poli: <b><?php echo htmlspecialchars($d['nama_poli']); ?></b></div>
                <div class="text-secondary">Spesialis: <b><?php echo htmlspecialchars($d['spesialis']); ?></b></div>
                <div class="text-secondary">Jadwal: <b><?php echo htmlspecialchars($d['jadwal']); ?></b></div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <footer class="py-4" style="background:#f8fafc;">
    <div class="container text-center text-secondary">© <?php echo date('Y'); ?> Rumkit</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

