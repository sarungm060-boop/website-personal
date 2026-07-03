<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Website Sekolah</title>

    <!-- CSS -->
    <link rel="stylesheet" href="/sekolahku/assets/css/style.css">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Animasi Masuk_keluar -->
    <link rel="stylesheet"
    href="https://unpkg.com/aos@2.3.4/dist/aos.css"/>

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

<!-- NAVBAR -->
<?php include 'components/navbar.php'; ?>

<!-- HERO -->
<?php include 'components/hero.php'; ?>

<!-- STATS -->
<?php include 'components/stats.php'; ?>

<!-- SAMBUTAN -->
<?php include 'components/sambutan.php'; ?>

<!-- VISI MISI -->
<?php include 'components/visi.php'; ?>

<!-- KONTAK -->
<?php include 'components/kontak.php'; ?>

<!-- FOOTER -->
<?php include 'components/footer.php'; ?>

<!-- JS -->
<script src="/sekolahku/assets/js/main.js" defer></script>

</body>
</html>