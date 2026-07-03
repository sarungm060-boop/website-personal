<?php
include __DIR__ . '/../config/koneksi.php';

$program = mysqli_query($conn, "
SELECT *
FROM program_unggulan
ORDER BY id ASC
");

$totalProgram = mysqli_num_rows($program);

$dataStat = mysqli_fetch_assoc(
  mysqli_query(
    $conn,
    "SELECT * FROM program_unggulan LIMIT 1"
  )
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Program Unggulan | SD Negeri Kedungrejo</title>

  <!-- CSS -->
  <link rel="stylesheet" href="/sekolahku/assets/css/style.css">

  <!-- FONT -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- FONT AWESOME -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Animasi Masuk_keluar -->
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />



  <style>
    /* =========================
RESET
========================= */

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: #f5f7fa;
      color: #1f2937;
    }

    .section-title {
      text-align: center;
      margin-bottom: 60px;
    }

    .section-title h2 {
      font-size: 48px;
      color: #0b6b61;
      margin-bottom: 10px;
    }

    .section-title p {
      color: #6b7280;
    }

    /* =========================
HERO
========================= */

    .program-hero {
      padding: 140px 20px;

      text-align: center;

      background:
        linear-gradient(135deg,
          #0f4c45,
          #0b6b61);

      color: white;

      position: relative;
      overflow: hidden;
    }

    .program-hero::before {
      content: "";

      position: absolute;

      width: 400px;
      height: 400px;

      background: rgba(255, 255, 255, .05);

      border-radius: 50%;

      top: -150px;
      right: -100px;
    }

    .hero-badge {

      display: inline-flex;
      align-items: center;
      gap: 10px;

      padding: 12px 24px;

      background: rgba(255, 255, 255, .1);

      border-radius: 40px;

      margin-bottom: 25px;
    }

    .program-hero h1 {
      font-size: 70px;
      margin-bottom: 20px;
    }

    .program-hero p {
      font-size: 22px;

      max-width: 850px;
      margin: auto;

      color: rgba(255, 255, 255, .85);
    }

    /* =========================
STATISTIK
========================= */

    .program-stats {
      padding: 90px 0;
    }

    .stats-container {
      width: 90%;
      margin: auto;

      display: grid;
      grid-template-columns: repeat(4, 1fr);

      gap: 25px;
    }

    .stat-card {

      background: white;

      padding: 35px;

      border-radius: 25px;

      text-align: center;

      box-shadow:
        0 10px 30px rgba(0, 0, 0, .08);

      transition: .4s;
    }

    .stat-card:hover {
      transform: translateY(-10px);
    }

    .stat-card i {
      font-size: 40px;
      color: #0b6b61;
      margin-bottom: 15px;
    }

    .stat-card h2 {
      font-size: 42px;
      color: #0b6b61;
    }

    .stat-card p {
      color: #6b7280;
    }

    /* =========================
PROGRAM UNGGULAN
========================= */

    .program-section {
      padding: 100px 0;
    }

    .program-container {
      width: 90%;
      margin: auto;

      display: grid;
      grid-template-columns: repeat(3, 1fr);

      gap: 30px;
    }

    .program-card {

      background: white;

      padding: 40px;

      border-radius: 25px;

      text-align: center;

      box-shadow:
        0 10px 30px rgba(0, 0, 0, .08);

      transition: .4s;
    }

    .program-card:hover {
      transform: translateY(-10px);
    }

    .program-icon {

      width: 90px;
      height: 90px;

      margin: auto auto 25px;

      background: #e7faf7;

      border-radius: 25px;

      display: flex;
      align-items: center;
      justify-content: center;
    }

    .program-icon i {
      font-size: 42px;
      color: #0b6b61;
    }

    .program-card h3 {
      margin-bottom: 15px;
    }

    .program-card p {
      line-height: 1.8;
      color: #6b7280;
    }

    /* =========================
TARGET CAPAIAN
========================= */

    .target-section {
      padding: 100px 0;
      background: white;
    }

    .timeline {
      width: 85%;
      margin: auto;
    }

    .timeline-item {

      display: flex;

      gap: 25px;

      padding: 25px;

      margin-bottom: 20px;

      background: #f8fafc;

      border-radius: 20px;

      transition: .3s;
    }

    .timeline-item:hover {
      transform: translateX(8px);
    }

    .kelas {

      min-width: 120px;

      font-weight: 700;

      color: #0b6b61;
    }

    /* =========================
COUNTER
========================= */

    .counter-section {

      padding: 100px 0;

      background:
        linear-gradient(135deg,
          #0f4c45,
          #0b6b61);

      color: white;
    }

    .counter-container {

      width: 90%;
      margin: auto;

      display: grid;

      grid-template-columns:
        repeat(3, 1fr);

      gap: 25px;
    }

    .counter-card {

      text-align: center;

      padding: 40px;

      background:
        rgba(255, 255, 255, .08);

      border-radius: 25px;
    }

    .counter-card h2 {
      font-size: 55px;
      margin-bottom: 10px;
    }

    .counter-card p {
      color: rgba(255, 255, 255, .8);
    }

    /* =========================
CTA
========================= */

    .cta {
      padding: 120px 20px;

      text-align: center;
    }

    .cta h2 {
      font-size: 50px;
      color: #0b6b61;
      margin-bottom: 20px;
    }

    .cta p {
      font-size: 18px;
      margin-bottom: 35px;
      color: #6b7280;
    }

    .cta-btn {

      display: inline-block;

      padding: 15px 35px;

      background: #0b6b61;

      color: white;

      text-decoration: none;

      border-radius: 50px;

      transition: .3s;
    }

    .cta-btn:hover {
      background: #09554d;
    }

    /* =========================
RESPONSIVE
========================= */

    @media(max-width:768px) {

      .program-hero h1 {
        font-size: 42px;
      }

      .program-hero p {
        font-size: 18px;
      }

      .stats-container,
      .program-container,
      .counter-container {
        grid-template-columns: 1fr;
      }

      .timeline {
        width: 90%;
      }

      .timeline-item {
        flex-direction: column;
      }

      .section-title h2 {
        font-size: 34px;
      }

      .cta h2 {
        font-size: 36px;
      }

    }
  </style>
</head>

<body>

  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

  <script>
    AOS.init({
      duration: 1200,
      easing: 'ease-in-out',
      once: false,
      mirror: true
    });
  </script>


  <?php include 'navbar.php'; ?>

  <!-- HERO -->
  <section class="program-hero">

    <div class="hero-badge">
      <i class="fa-solid fa-star"></i>
      Program Terbaik Sekolah
    </div>

    <h1>Program Unggulan</h1>

    <p>
      Membentuk peserta didik yang beriman,
      berkarakter, berprestasi,
      dan siap menghadapi perkembangan teknologi.
    </p>

  </section>

  <!-- STATISTIK -->
  <section class="program-stats">

    <div class="stats-container">

      <div class="stat-card">
        <i class="fa-solid fa-star"></i>
        <h2>
          <?= $totalProgram; ?>
        </h2>
        <p>Program Unggulan</p>
      </div>

      <div class="stat-card">
        <i class="fa-solid fa-user-graduate"></i>
        <h2>
          <?= $dataStat['jumlah_siswa']; ?>+
        </h2>
        <p>Peserta Didik</p>
      </div>

      <div class="stat-card">
        <i class="fa-solid fa-chalkboard-user"></i>
        <h2>
          <?= $dataStat['jumlah_guru']; ?>
        </h2>
        <p>Tenaga Pengajar</p>
      </div>

      <div class="stat-card">
        <i class="fa-solid fa-award"></i>
        <h2>
          <?= $dataStat['akreditasi']; ?>
        </h2>
        <p>Akreditasi</p>
      </div>

    </div>

  </section>

  <!-- PROGRAM -->
  <section class="program-section">

    <div class="section-title">
      <h2>Program Unggulan Sekolah</h2>
      <p>Program terbaik untuk mengembangkan potensi siswa</p>
    </div>

    <div class="program-container">

      <?php
      mysqli_data_seek($program, 0);

      while ($row = mysqli_fetch_assoc($program)) {
        ?>

        <div class="program-card">

          <div class="program-icon">
            <i class="fa-solid <?= $row['icon']; ?>"></i>
          </div>

          <h3>
            <?= $row['nama_program']; ?>
          </h3>

          <p>
            <?= $row['deskripsi']; ?>
          </p>

        </div>

      <?php } ?>

    </div>

  </section>

  <!-- TARGET -->
  <section class="target-section">

    <div class="section-title">
      <h2>Target Capaian Peserta Didik</h2>
    </div>

    <div class="timeline">

      <div class="timeline-item">
        <div class="kelas">Kelas 1</div>
        <div>Mampu membaca dan menulis dasar.</div>
      </div>

      <div class="timeline-item">
        <div class="kelas">Kelas 2</div>
        <div>Memahami literasi dan numerasi dasar.</div>
      </div>

      <div class="timeline-item">
        <div class="kelas">Kelas 3</div>
        <div>Memiliki hafalan surat pendek dan karakter disiplin.</div>
      </div>

      <div class="timeline-item">
        <div class="kelas">Kelas 4</div>
        <div>Mampu menggunakan teknologi secara positif.</div>
      </div>

      <div class="timeline-item">
        <div class="kelas">Kelas 5</div>
        <div>Mengembangkan prestasi akademik dan non-akademik.</div>
      </div>

      <div class="timeline-item">
        <div class="kelas">Kelas 6</div>
        <div>Siap melanjutkan pendidikan ke jenjang berikutnya.</div>
      </div>

    </div>

  </section>

  <!-- COUNTER -->
  <section class="counter-section">

    <div class="counter-container">

      <div class="counter-card">
        <h2>95%</h2>
        <p>Lulusan Melanjutkan Pendidikan</p>
      </div>

      <div class="counter-card">
        <h2>15+</h2>
        <p>Prestasi Setiap Tahun</p>
      </div>

      <div class="counter-card">
        <h2>100%</h2>
        <p>Guru Berkualifikasi S1</p>
      </div>

    </div>

  </section>

  <!-- CTA -->
  <section class="cta">

    <h2>Bersama Membangun Masa Depan</h2>

    <p>
      Program unggulan kami dirancang untuk membentuk
      peserta didik yang cerdas, berkarakter, dan berprestasi.
    </p>

    <a href="pendaftaran.php" class="cta-btn">
      Daftar Sekarang
    </a>

  </section>

  <?php include 'footer.php'; ?>

</body>

</html>