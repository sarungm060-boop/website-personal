<?php
include __DIR__ . '/../config/koneksi.php';

$query = mysqli_query(
  $conn,
  "SELECT * FROM stats WHERE id=1"
);

$stats = mysqli_fetch_assoc($query);
?>

<section class="stats">

  <div class="stats-container">

    <div class="stat-card">
      <h2><?= $stats['jumlah_siswa']; ?>+</h2>
      <p>Siswa Aktif</p>
    </div>

    <div class="stat-card">
      <h2><?= $stats['jumlah_guru']; ?></h2>
      <p>Tenaga Pengajar</p>
    </div>

    <div class="stat-card">
      <h2><?= $stats['program_unggulan']; ?></h2>
      <p>Program Unggulan</p>
    </div>

    <div class="stat-card">
      <h2><?= $stats['akreditasi']; ?></h2>
      <p>Akreditasi</p>
    </div>

  </div>

</section>