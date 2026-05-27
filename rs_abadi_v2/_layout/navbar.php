<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$loggedIn = isset($_SESSION['login']) && $_SESSION['login'] === true;
$role = $_SESSION['role'] ?? null;
?>

<nav class="navbar navbar-expand-lg navbar-custom p-3">
  <div class="container-fluid">
    <a class="navbar-brand text-decoration-none" href="/rs_abadi_v2/index.php">🏥 Rumkit</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link text-white" href="/rs_abadi_v2/tentang_kami.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="/rs_abadi_v2/layanan.php">Layanan</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="/rs_abadi_v2/dokter.php">Dokter</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="/rs_abadi_v2/kontak.php">Kontak</a></li>
      </ul>

      <div class="d-flex gap-2">
        <?php if($loggedIn): ?>
          <a class="btn btn-light" href="<?php echo $role === 'admin' ? '/rs_abadi_v2/admin/dashboard.php' : ($role === 'dokter' ? '/rs_abadi_v2/dokter/dashboard.php' : '/rs_abadi_v2/pasien/dashboard.php'); ?>">Dashboard</a>
          <a class="btn btn-light" href="/rs_abadi_v2/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn btn-light" href="/rs_abadi_v2/login.php">Login</a>
          <a class="btn btn-light" href="/rs_abadi_v2/register.php">Sign Up</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

