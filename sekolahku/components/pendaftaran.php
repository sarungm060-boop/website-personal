<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pendaftaran Siswa Baru</title>

  <!-- CSS -->
  <link rel="stylesheet" href="/sekolahku/assets/css/style.css">

  <!-- FONT -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- ICON -->
  <link rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <link rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Animasi Masuk_keluar -->
    <link rel="stylesheet"
    href="https://unpkg.com/aos@2.3.4/dist/aos.css"/>

  <style>

  *{
    margin:0;
    padding:0;
    box-sizing:border-box;
  }

  body{
    font-family:'Poppins', sans-serif;
    background:#f5f7fa;
    color:#1f2937;
  }

  a{
    text-decoration:none;
  }

  /* =========================
      HERO
  ========================= */
  .ppdb-hero{
    background: linear-gradient(135deg,#064d45,#0b6b61);
    padding:120px 20px 140px;
    position:relative;
    overflow:hidden;
    text-align:center;
    color:white;
  }

  .ppdb-hero::before{
    content:"";
    position:absolute;
    width:450px;
    height:450px;
    background:rgba(255,255,255,0.05);
    border-radius:50%;
    top:-180px;
    right:-120px;
  }

  .ppdb-badge{
    display:inline-flex;
    align-items:center;
    gap:10px;

    padding:12px 24px;

    background:rgba(255,255,255,0.08);

    border:1px solid rgba(255,255,255,0.1);

    border-radius:40px;

    margin-bottom:30px;

    font-weight:600;
  }

  .ppdb-hero h1{
    font-size:72px;
    line-height:1.1;
    margin-bottom:20px;
  }

  .ppdb-hero p{
    font-size:24px;
    color:rgba(255,255,255,0.8);
  }

  .scroll-text{
    margin-top:55px;
    font-size:15px;
    color:rgba(255,255,255,0.7);
  }

  .scroll-icon{
    margin-top:15px;
    font-size:32px;
    animation: turun 1.5s infinite;
  }

  @keyframes turun{
    0%{transform:translateY(0);}
    50%{transform:translateY(10px);}
    100%{transform:translateY(0);}
  }

  /* =========================
      CONTENT
  ========================= */
  .ppdb-wrapper{
    width:90%;
    max-width:1100px;
    margin:-70px auto 100px;
    position:relative;
    z-index:5;
  }

  .ppdb-card{
    background:white;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
    margin-bottom:40px;
  }

  .ppdb-header{
    background:linear-gradient(135deg,#075e54,#0b6b61);
    color:white;

    padding:28px 35px;

    display:flex;
    align-items:center;
    gap:15px;
  }

  .ppdb-header i{
    font-size:30px;
  }

  .ppdb-header h2{
    font-size:36px;
  }

  .ppdb-body{
    padding:40px;
  }

  /* =========================
      INFO BOX
  ========================= */
  .info-box{
    background:#eff6ff;
    border-left:5px solid #0d6efd;

    padding:22px 25px;

    border-radius:15px;

    margin-bottom:35px;

    font-size:20px;
    font-weight:600;
    color:#0b4db8;
  }

  /* =========================
      GRID
  ========================= */
  .info-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:25px;
    margin-top:40px;
  }

  .info-grid a{
    text-decoration: none;
    color: inherit;
  }

  .info-grid a:hover{
    color: inherit;
  }

  .info-item{
    background:#f8fafc;
    border-radius:22px;
    padding:35px 30px;
    text-align:center;
    transition:.3s;
  }

  .info-item:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
  }

  .info-icon{
    width:75px;
    height:75px;

    margin:auto auto 25px;

    border-radius:22px;

    background:rgba(0,201,167,0.1);

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:34px;
    color:#0b6b61;
  }

  .info-item h3{
    margin-bottom:15px;
    font-size:28px;
    color:#1f2937;
  }

  .info-item p{
    line-height:1.8;
    color:#6b7280;
  }

  /* =========================
      MANUAL BOX
  ========================= */
  .manual-box{
    margin-top:40px;

    background:#fffbea;
    border-left:5px solid orange;

    padding:30px;

    border-radius:18px;
  }

  .manual-box h3{
    margin-bottom:15px;
    font-size:28px;
  }

  .manual-box p{
    line-height:2;
    color:#4b5563;
  }

  /* =========================
      LOCATION
  ========================= */
  .location-box{
    margin-top:35px;

    background:#f8fafc;

    padding:35px;

    border-radius:22px;
  }

  .location-box h3{
    margin-bottom:20px;
    font-size:28px;
  }

  .location-box p{
    line-height:2;
    color:#4b5563;
  }

  .map-link{
    display:inline-flex;
    align-items:center;
    gap:10px;

    margin-top:25px;

    background:#0b6b61;
    color:white;

    padding:15px 25px;

    border-radius:14px;

    transition:.3s;
  }

  .map-link:hover{
    background:#09554d;
    transform:translateY(-3px);
  }

  /* =========================
      CONTACT
  ========================= */
  .contact-box{
    background:#f8fafc;
    padding:35px;
    border-radius:22px;
    margin-top:35px;
  }

  .contact-box h3{
    font-size:28px;
    margin-bottom:20px;
  }

  .contact-box p{
    line-height:2;
    color:#4b5563;
  }

  /* =========================
      NOTES
  ========================= */
  .note-card{
    background:white;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.08);
  }

  .note-header{
    background:orange;
    color:white;

    padding:28px 35px;

    font-size:34px;
    font-weight:700;

    display:flex;
    align-items:center;
    gap:15px;
  }

  .note-body{
    padding:40px;
  }

  .note-item{
    display:flex;
    gap:18px;

    margin-bottom:28px;

    line-height:2;
    color:#4b5563;
  }

  .note-item i{
    color:orange;
    font-size:22px;
    margin-top:6px;
  }

  /* =========================
      RESPONSIVE
  ========================= */
  @media(max-width:768px){

    .ppdb-hero h1{
      font-size:44px;
    }

    .ppdb-hero p{
      font-size:18px;
    }

    .ppdb-header h2{
      font-size:24px;
    }

    .info-item h3,
    .manual-box h3,
    .location-box h3,
    .contact-box h3{
      font-size:22px;
    }

    .ppdb-body{
      padding:25px;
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

<?php include '../components/navbar.php'; ?>

<!-- HERO -->
<section class="ppdb-hero">

  <div class="ppdb-badge" data-aos="fade-up">
    <i class="fa-solid fa-user-plus"></i>
    Tahun Ajaran 2026/2027
  </div>

  <h1 data-aos="fade-up">Penerimaan Siswa Baru</h1>

  <p data-aos="fade-up" data-aos-delay="200">
    Informasi Pendaftaran Peserta Didik Baru
    SD Negeri Kedungrejo
  </p>

  <div class="scroll-text" data-aos="fade-up" data-aos-delay="400">
    Lihat Informasi
  </div>

  <div class="scroll-icon" data-aos="fade-up" data-aos-delay="600">
    <i class="fa-solid fa-arrow-down"></i>
  </div>

</section>

<!-- CONTENT -->
<div class="ppdb-wrapper">

  <!-- CARD -->
  <div class="ppdb-card">

    <div class="ppdb-header">
      <i class="fa-solid fa-shield-halved" data-aos="fade-up"></i>
      <h2 data-aos="fade-up">Sistem Penerimaan Murid Baru (SPMB)</h2>
    </div>

    <div class="ppdb-body">

      <div class="info-box"data-aos="fade-up" data-aos-delay="200">
        Pendaftaran Penerimaan Siswa Baru Tahun Ajaran
        2026/2027 akan diumumkan melalui:
      </div>

      <!-- GRID -->
      <div class="info-grid">

      <a href="/sekolahku/index.php" data-aos="fade-up">
        <div class="info-item">
          <div class="info-icon">
            <i class="fa-solid fa-globe"></i>
          </div>
            <h3>Website Sekolah</h3>
            <p>
              https://sdnkedungrejo.sch.id
            </p>
        </div>
      </a>

      <a href="#footer" data-aos="fade-up" data-aos-delay="200">
        <div class="info-item">
          <div class="info-icon">
            <i class="fa-solid fa-comments"></i>
          </div>

          <h3>Media Sosial</h3>

          <p>
            Facebook, Instagram,
            dan WhatsApp
          </p>
        </div>
      </a>

        
      <a href="#">
        <div class="info-item" data-aos="fade-up" data-aos-delay="400">
          <div class="info-icon">
            <i class="fa-solid fa-school"></i>
          </div>

          <h3>Sekolah</h3>

          <p>
            Pengumuman di papan
            informasi sekolah
          </p>
        </div>
      </a>

      </div>

      <!-- MANUAL -->
      <div class="manual-box" data-aos="fade-up">

        <h3>Proses Pendaftaran Manual</h3>

        <p>
          Pendaftaran dilakukan secara langsung di sekolah
          dengan membawa berkas persyaratan yang telah ditentukan.
        </p>

      </div>

      <!-- LOCATION -->
      <div class="location-box" data-aos="fade-up">

        <h3>
          <i class="fa-solid fa-location-dot"></i>
          Lokasi Pendaftaran
        </h3>

        <p>
          Jl. KH. Abdurrahman Karangrejo,<br>
          Sodung Deje, Sumberejo, Kec. Banyuputih,<br> Kabupaten Situbondo, Jawa Timur 68374 <br>
        </p>

        <a href="https://maps.app.goo.gl/6V66cLusrZk424KA7" 
        class="map-link">
          <i class="fa-solid fa-map-location-dot"></i>
          Lihat di Peta
        </a>

      </div>

      <!-- CONTACT -->
      <div class="contact-box" data-aos="fade-up">

        <h3>
          <i class="fa-solid fa-phone"></i>
          Kontak Panitia PPDB
        </h3>

        <p>
          Telepon : 083130500748 <br>
          Email : info@sdnkedungrejo.sch.id <br>
          Jam Kerja : Senin-Jumat, 07.30-14.00 WIB
        </p>

      </div>

    </div>
  </div>

  <!-- NOTE -->
  <div class="note-card" data-aos="fade-up">

    <div class="note-header">
      <i class="fa-solid fa-triangle-exclamation"></i>
      Catatan Penting
    </div>

    <div class="note-body">

      <div class="note-item">
        <i class="fa-solid fa-circle-info"></i>

        <p>
          Informasi lengkap mengenai jadwal,
          persyaratan, dan prosedur pendaftaran
          akan diumumkan mendekati masa pendaftaran.
        </p>
      </div>

      <div class="note-item">
        <i class="fa-solid fa-circle-info"></i>

        <p>
          Pastikan selalu memantau pengumuman resmi
          dari sekolah melalui channel yang tersedia.
        </p>
      </div>

      <div class="note-item">
        <i class="fa-solid fa-circle-info"></i>

        <p>
          Pendaftaran dilakukan secara langsung di sekolah
          dengan membawa berkas persyaratan asli dan fotokopi.
        </p>
      </div>

    </div>
  </div>

</div>

<?php include '../components/footer.php'; ?>

</body>
</html>