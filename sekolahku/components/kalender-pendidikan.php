<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Kalender Pendidikan | SD Negeri Kedungrejo</title>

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

    /* =========================
HERO
========================= */

    .calendar-hero {
      padding: 140px 20px;

      text-align: center;

      background:
        linear-gradient(135deg,
          #0f4c45,
          #0b6b61);

      color: white;
    }

    .calendar-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;

      padding: 12px 24px;

      background: rgba(255, 255, 255, .1);

      border-radius: 40px;

      margin-bottom: 25px;
    }

    .calendar-hero h1 {
      font-size: 65px;
      margin-bottom: 20px;
    }

    .calendar-hero p {
      font-size: 22px;
      color: rgba(255, 255, 255, .85);
    }

    /* =========================
INFO CARD
========================= */

    .info-section {
      padding: 80px 0;
    }

    .info-grid {
      width: 90%;
      margin: auto;

      display: grid;
      grid-template-columns: repeat(4, 1fr);

      gap: 25px;
    }

    .info-card {
      background: white;

      padding: 35px;

      text-align: center;

      border-radius: 25px;

      box-shadow:
        0 10px 25px rgba(0, 0, 0, .08);

      transition: .3s;
    }

    .info-card:hover {
      transform: translateY(-10px);
    }

    .info-card i {
      font-size: 40px;
      color: #0b6b61;
      margin-bottom: 15px;
    }

    .info-card h3 {
      margin-bottom: 10px;
    }

    /* =========================
TITLE
========================= */

    .section-title {
      text-align: center;
      margin-bottom: 60px;
    }

    .section-title h2 {
      font-size: 45px;
      color: #0b6b61;
      margin-bottom: 10px;
    }

    /* =========================
TIMELINE
========================= */

    .timeline-section {
      padding: 100px 0;
    }

    .timeline {
      width: 85%;
      margin: auto;

      position: relative;
    }

    .timeline::before {
      content: "";

      position: absolute;

      left: 140px;
      top: 0;

      width: 4px;
      height: 100%;

      background: #0b6b61;
    }

    .timeline-item {
      display: flex;

      gap: 40px;

      margin-bottom: 35px;

      position: relative;
    }

    .timeline-month {
      width: 120px;

      font-weight: 700;

      color: #0b6b61;
    }

    .timeline-content {

      background: white;

      padding: 25px;

      border-radius: 20px;

      flex: 1;

      box-shadow:
        0 10px 25px rgba(0, 0, 0, .08);
    }

    .timeline-dot {
      width: 18px;
      height: 18px;

      background: #0b6b61;

      border-radius: 50%;

      position: absolute;

      left: 133px;
      top: 25px;
    }

    /* =========================
AGENDA
========================= */

    .agenda-section {
      padding: 100px 0;
      background: white;
    }

    .agenda-grid {
      width: 90%;
      margin: auto;

      display: grid;
      grid-template-columns: repeat(3, 1fr);

      gap: 25px;
    }

    .agenda-card {
      padding: 35px;

      border-radius: 25px;

      background: #f8fafc;

      transition: .3s;
    }

    .agenda-card:hover {
      transform: translateY(-8px);
    }

    .agenda-card i {
      font-size: 40px;
      color: #0b6b61;
      margin-bottom: 20px;
    }

    /* =========================
DOWNLOAD
========================= */

    .download-section {
      padding: 120px 20px;

      text-align: center;

      background:
        linear-gradient(135deg,
          #0f4c45,
          #0b6b61);

      color: white;
    }

    .download-section h2 {
      font-size: 50px;
      margin-bottom: 20px;
    }

    .download-btn {

      display: inline-block;

      margin-top: 20px;

      padding: 15px 35px;

      background: white;

      color: #0b6b61;

      border-radius: 50px;

      text-decoration: none;

      font-weight: 600;
    }

    /* =========================
RESPONSIVE
========================= */

    @media(max-width:768px) {

      .info-grid,
      .agenda-grid {
        grid-template-columns: 1fr;
      }

      .timeline {
        width: 95%;
      }

      .timeline::before {
        display: none;
      }

      .timeline-item {
        flex-direction: column;
      }

      .timeline-dot {
        display: none;
      }

      .calendar-hero h1 {
        font-size: 40px;
      }

      .section-title h2 {
        font-size: 32px;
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
  <section class="calendar-hero">

    <div class="calendar-badge">
      <i class="fa-solid fa-calendar-days"></i>
      Tahun Ajaran 2026/2027
    </div>

    <h1>Kalender Pendidikan</h1>

    <p>
      Informasi kegiatan akademik selama satu tahun pelajaran.
    </p>

  </section>

  <!-- INFO -->
  <section class="info-section">

    <div class="info-grid">

      <div class="info-card">
        <i class="fa-solid fa-school"></i>
        <h3>14 Juli 2026</h3>
        <p>Awal Tahun Pelajaran</p>
      </div>

      <div class="info-card">
        <i class="fa-solid fa-book"></i>
        <h3>Semester Ganjil</h3>
        <p>Juli - Desember</p>
      </div>

      <div class="info-card">
        <i class="fa-solid fa-pen"></i>
        <h3>PAS</h3>
        <p>Desember 2026</p>
      </div>

      <div class="info-card">
        <i class="fa-solid fa-graduation-cap"></i>
        <h3>Kelulusan</h3>
        <p>Juni 2027</p>
      </div>

    </div>

  </section>

  <!-- SEMESTER 1 -->
  <section class="timeline-section">

    <div class="section-title">
      <h2>Semester Ganjil</h2>
    </div>

    <div class="timeline">

      <div class="timeline-item">
        <div class="timeline-month">Juli</div>
        <div class="timeline-dot"></div>
        <div class="timeline-content">Awal Tahun Pelajaran</div>
      </div>

      <div class="timeline-item">
        <div class="timeline-month">Agustus</div>
        <div class="timeline-dot"></div>
        <div class="timeline-content">Peringatan HUT RI</div>
      </div>

      <div class="timeline-item">
        <div class="timeline-month">September</div>
        <div class="timeline-dot"></div>
        <div class="timeline-content">Penilaian Tengah Semester</div>
      </div>

      <div class="timeline-item">
        <div class="timeline-month">Desember</div>
        <div class="timeline-dot"></div>
        <div class="timeline-content">Penilaian Akhir Semester</div>
      </div>

    </div>

  </section>

  <!-- SEMESTER 2 -->
  <section class="timeline-section">

    <div class="section-title">
      <h2>Semester Genap</h2>
    </div>

    <div class="timeline">

      <div class="timeline-item">
        <div class="timeline-month">Januari</div>
        <div class="timeline-dot"></div>
        <div class="timeline-content">Awal Semester Genap</div>
      </div>

      <div class="timeline-item">
        <div class="timeline-month">Maret</div>
        <div class="timeline-dot"></div>
        <div class="timeline-content">Penilaian Tengah Semester</div>
      </div>

      <div class="timeline-item">
        <div class="timeline-month">Mei</div>
        <div class="timeline-dot"></div>
        <div class="timeline-content">Ujian Sekolah</div>
      </div>

      <div class="timeline-item">
        <div class="timeline-month">Juni</div>
        <div class="timeline-dot"></div>
        <div class="timeline-content">Pembagian Rapor</div>
      </div>

    </div>

  </section>

  <!-- AGENDA -->
  <section class="agenda-section">

    <div class="section-title">
      <h2>Agenda Sekolah</h2>
    </div>

    <div class="agenda-grid">

      <div class="agenda-card">
        <i class="fa-solid fa-users"></i>
        <h3>Class Meeting</h3>
      </div>

      <div class="agenda-card">
        <i class="fa-solid fa-mosque"></i>
        <h3>Pesantren Ramadhan</h3>
      </div>

      <div class="agenda-card">
        <i class="fa-solid fa-music"></i>
        <h3>Pentas Seni</h3>
      </div>

    </div>

  </section>

  <!-- DOWNLOAD -->
  <section class="download-section">

    <h2>Unduh Kalender Lengkap</h2>

    <p>
      Klik tombol berikut untuk mengunduh kalender pendidikan sekolah.
    </p>

    <a href="#" class="download-btn">
      <i class="fa-solid fa-download"></i>
      Download PDF
    </a>

  </section>

  <?php include 'footer.php'; ?>

</body>

</html>