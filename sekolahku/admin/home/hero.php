<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

include __DIR__ . '/../../config/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM hero WHERE id=1");
$hero = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Hero</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            background: #f4f7fa;
        }

        /* MAIN */
        .main {
            flex: 1;
            padding: 40px;
        }

        .page-title {
            margin-bottom: 30px;
        }

        .page-title h1 {
            color: #0b6b61;
        }

        .page-title p {
            color: #666;
            margin-top: 5px;
        }

        /* CARD */
        .hero-card {
            background: white;
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
        }

        /* PREVIEW */
        .preview-box {
            background: #f8fafc;
            border-radius: 20px;
            padding: 20px;
        }

        .preview-box h3 {
            margin-bottom: 20px;
            color: #0b6b61;
        }

        .preview-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .preview-grid img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 12px;
            outline: none;
        }

        .form-group textarea {
            resize: none;
        }

        .btn-save {
            background: #0b6b61;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: .3s;
        }

        .btn-save:hover {
            background: #09554d;
        }

        @media(max-width:900px) {

            .hero-grid {
                grid-template-columns: 1fr;
            }

        }
    </style>
</head>

<body>

    <?php include '../sidebar.php'; ?>

    <div class="main">

        <div class="page-title">
            <h1>Hero Website</h1>
            <p>Kelola banner utama website sekolah.</p>
        </div>

        <div class="hero-card">

            <div class="hero-grid">

                <!-- PREVIEW -->
                <div class="preview-box">

                    <h3>Preview Hero</h3>

                    <div class="preview-grid">

                        <img src="/sekolahku/assets/images/<?= $hero['foto1']; ?>">

                        <img src="/sekolahku/assets/images/<?= $hero['foto2']; ?>">

                        <img src="/sekolahku/assets/images/<?= $hero['foto3']; ?>">

                        <img src="/sekolahku/assets/images/<?= $hero['foto4']; ?>">

                    </div>

                </div>

                <!-- FORM -->
                <div>

                    <form action="proses-hero.php" method="POST" enctype="multipart/form-data">

                        <div class="form-group">
                            <label>Badge Informasi</label>

                            <input type="text" name="badge" value="<?= $hero['badge']; ?>">
                        </div>

                        <div class="form-group">
                            <label>Judul Hero</label>

                            <input type="text" name="judul" value="<?= $hero['judul']; ?>">
                        </div>

                        <div class="form-group">
                            <label>Tagline</label>

                            <textarea rows="5" name="tagline"><?= $hero['tagline']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Foto Hero 1</label>
                            <input type="file" name="foto1">
                        </div>

                        <div class="form-group">
                            <label>Foto Hero 2</label>
                            <input type="file" name="foto2">
                        </div>

                        <div class="form-group">
                            <label>Foto Hero 3</label>
                            <input type="file" name="foto3">
                        </div>

                        <div class="form-group">
                            <label>Foto Hero 4</label>
                            <input type="file" name="foto4">
                        </div>

                        <button class="btn-save" type="submit">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Simpan Perubahan
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</body>

</html>