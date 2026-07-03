<?php
include __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM visi LIMIT 1");
$data = mysqli_fetch_assoc($query);

$misi = explode("\n", $data['misi']);
?>

<section class="visi-section" id="visi">

  <div class="visi-container">

    <!-- LEFT -->
    <div class="visi-left">

      <div class="visi-badge" data-aos="fade-right">
        <?= $data['nama_sekolah']; ?>
      </div>

      <h2 data-aos="fade-right" data-aos-delay="200">
        Visi & Misi <span>Sekolah</span>
      </h2>

      <p data-aos="fade-right" data-aos-delay="400">
        <?= $data['tagline']; ?>
      </p>

      <div class="visi-line" data-aos="fade-up"></div>

    </div>

    <!-- RIGHT -->
    <div class="visi-right">

      <!-- VISI -->
      <div class="visi-card" data-aos="fade-left">

        <div class="visi-header">

          <div class="visi-icon">
            <i class="fa-solid fa-eye"></i>
          </div>

          <h3>Visi</h3>

        </div>

        <p>
          <?= $data['visi']; ?>
        </p>

      </div>

      <!-- MISI -->
      <div class="visi-card" data-aos="fade-left">
        <div class="visi-header">

          <div class="visi-icon">
            <i class="fa-solid fa-bullseye"></i>
          </div>

          <h3>Misi</h3>

        </div>

        <ul>

          <?php foreach ($misi as $item): ?>
            <?php if (trim($item) != ''): ?>

              <li><?= trim($item); ?></li>

            <?php endif; ?>
          <?php endforeach; ?>

        </ul>

      </div>

    </div>

  </div>

</section>