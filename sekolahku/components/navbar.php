<?php
include __DIR__ . '/../config/koneksi.php';


$queryKontak = mysqli_query(
  $conn,
  "SELECT * FROM kontak LIMIT 1"
);


$kontak = mysqli_fetch_assoc($queryKontak);

?>


<nav class="navbar">

  <div class="container">


    <div class="logo">


      <img src="/sekolahku/assets/images/<?= $kontak['logo'] ?? 'logo.png'; ?>">


      <h1 class="logo-text">

        <?= $kontak['nama_sekolah'] ?? 'Sekolah'; ?>

      </h1>


    </div>


    <!-- Menu -->
    <ul class="menu">

      <li><a href="/sekolahku/index.php">home</a></li>

      <li class="dropdown">
        <a href="#">Profil</a>
        <ul class="dropdown-menu">
          <li><a href="/sekolahku/identitas-sekolah.php">Identitas Sekolah</a></li>
          <li><a href="/sekolahku/sejarah.php">Sejarah</a></li>
          <li><a href="#akreditasi">Akreditasi</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="#">Akademik</a>
        <ul class="dropdown-menu">
          <li><a href="/sekolahku/fasilitas.php">Fasilitas</a></li>
          <li><a href="/sekolahku/ekstrakurikuler.php">Ekstrakurikuler</a></li>
          <li><a href="/sekolahku/components/program-unggulan.php">Program Unggulan</a></li>
          <li><a href="/sekolahku/components/kalender-pendidikan.php">Kalender Pendidikan</a></li>
        </ul>
      </li>

      <li class="dropdown">
        <a href="#">PPDB</a>
        <ul class="dropdown-menu">
          <li><a href="/sekolahku/components/pendaftaran.php">Informasi PPDB</a></li>
          <li><a href="#">Link Pendaftaran</a></li>
        </ul>
      </li>

      <li><a href="#berita">Berita</a></li>
      <li><a href="#footer">Kontak</a></li>

    </ul>

  </div>
</nav>
.main-content {
margin-left: 0; /* Hapus margin kiri karena sidebar sudah tidak ada */
margin-top: 90px; /* Memberi jarak atas sebesar 90px agar tidak tertutup menu */
padding: 20px;
width: 100%;
box-sizing: border-box;
}