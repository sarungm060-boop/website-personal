<?php
include __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM hero WHERE id=1");
$hero = mysqli_fetch_assoc($query);
?>

<section class="hero" id="hero">

  <div class="hero-container">

    <!-- KIRI -->
    <div class="hero-left">

      <div class="hero-badge" data-aos="fade-right">
        <span></span>
        <?= $hero['badge']; ?>
      </div>

      <h1 data-aos="fade-up" data-aos-delay="200">
        Selamat Datang di <br>
        <span><?= $hero['judul']; ?></span>
      </h1>

      <p data-aos="fade-up" data-aos-delay="400">
        <?= $hero['tagline']; ?>
      </p>

      <div class="hero-btn">

        <a href="#visi" class="btn btn-outline" data-aos="fade-up">
          Visi & Misi →
        </a>

        <a href="/sekolahku/components/pendaftaran.php" class="btn btn-primary" data-aos="fade-up" data-aos-delay="200">
          Penerimaan Siswa Baru →
        </a>

      </div>

    </div>

    <!-- KANAN -->
    <div class="hero-right">

      <img src="./assets/images/<?= $hero['foto1']; ?>" data-aos="zoom-in-left" data-aos-delay="100">

      <img src="./assets/images/<?= $hero['foto2']; ?>" data-aos="zoom-in-left" data-aos-delay="300">

      <img src="./assets/images/<?= $hero['foto3']; ?>" data-aos="zoom-in-left" data-aos-delay="500">

      <img src="./assets/images/<?= $hero['foto4']; ?>" data-aos="zoom-in-left" data-aos-delay="700">

    </div>

  </div>

</section>