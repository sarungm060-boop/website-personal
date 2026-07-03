<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

$totalProgram = 0;
$totalBerita = 0;
$totalFasilitas = 0;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f4f7fa;
            display: flex;
        }

        .main {
            flex: 1;
            padding: 35px;
        }

        /* HEADER */

        .welcome-box {
            background: linear-gradient(135deg, #0b6b61, #0f8578);
            color: white;
            padding: 35px;
            border-radius: 25px;
            margin-bottom: 30px;
        }

        .welcome-box h1 {
            font-size: 34px;
            margin-bottom: 10px;
        }

        .welcome-box p {
            opacity: .9;
        }

        /* STATS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .stat-card i {
            font-size: 30px;
            color: #0b6b61;
            margin-bottom: 15px;
        }

        .stat-card h2 {
            color: #0b6b61;
            margin-bottom: 5px;
        }

        .stat-card p {
            color: #666;
        }

        /* MENU CEPAT */

        .section-title {
            margin-bottom: 20px;
            color: #0b6b61;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .menu-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-decoration: none;
            color: #222;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
        }

        .menu-card i {
            font-size: 35px;
            color: #0b6b61;
            margin-bottom: 15px;
        }

        .menu-card h3 {
            margin-bottom: 8px;
        }

        .menu-card p {
            color: #666;
            font-size: 14px;
        }
    </style>

</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main">

        <div class="welcome-box">
            <h1>
                Selamat Datang,
                <?= $_SESSION['admin_nama']; ?>
            </h1>

            <p>
                Kelola seluruh konten website sekolah dari dashboard ini.
            </p>
        </div>

        <div class="stats-grid">

            <div class="stat-card">
                <i class="fa-solid fa-star"></i>
                <h2><?= $totalProgram; ?></h2>
                <p>Program Unggulan</p>
            </div>

            <div class="stat-card">
                <i class="fa-solid fa-newspaper"></i>
                <h2><?= $totalBerita; ?></h2>
                <p>Berita</p>
            </div>

            <div class="stat-card">
                <i class="fa-solid fa-building"></i>
                <h2><?= $totalFasilitas; ?></h2>
                <p>Fasilitas</p>
            </div>

            <div class="stat-card">
                <i class="fa-solid fa-user"></i>
                <h2>1</h2>
                <p>Administrator</p>
            </div>

        </div>

        <h2 class="section-title">
            Menu Cepat
        </h2>

        <div class="menu-grid">

            <a href="/sekolahku/admin/home/hero.php" class="menu-card">
                <i class="fa-solid fa-image"></i>
                <h3>Hero Website</h3>
                <p>Kelola banner utama website.</p>
            </a>

            <a href="profil-sekolah.php" class="menu-card">
                <i class="fa-solid fa-school"></i>
                <h3>Profil Sekolah</h3>
                <p>Identitas, visi misi, dan sambutan.</p>
            </a>

            <a href="program-unggulan.php" class="menu-card">
                <i class="fa-solid fa-star"></i>
                <h3>Program Unggulan</h3>
                <p>Kelola program unggulan sekolah.</p>
            </a>

            <a href="fasilitas.php" class="menu-card">
                <i class="fa-solid fa-building"></i>
                <h3>Fasilitas</h3>
                <p>Kelola fasilitas sekolah.</p>
            </a>

            <a href="berita.php" class="menu-card">
                <i class="fa-solid fa-newspaper"></i>
                <h3>Berita</h3>
                <p>Publikasikan berita terbaru.</p>
            </a>

        </div>

    </div>

</body>

</html>