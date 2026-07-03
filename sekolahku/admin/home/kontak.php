<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

$query = mysqli_query(
    $conn,
    "SELECT * FROM kontak LIMIT 1"
);

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kontak & Footer</title>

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
            padding: 40px;
        }

        .page-title {
            margin-bottom: 30px;
        }

        .page-title h1 {
            color: #0b6b61;
            margin-bottom: 5px;
        }

        .page-title p {
            color: #666;
        }

        .kontak-card {
            background: white;
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .kontak-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 35px;
        }

        .preview-box {
            background: #f8fafc;
            border-radius: 20px;
            padding: 25px;
        }

        .preview-box h3 {
            color: #0b6b61;
            margin-bottom: 20px;
            text-align: center;
        }

        .logo-preview {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .logo-preview img {
            width: 120px;
            height: 120px;
            object-fit: contain;
        }

        .preview-school {
            text-align: center;
            margin-bottom: 20px;
        }

        .preview-school h4 {
            color: #0b6b61;
            margin-bottom: 5px;
        }

        .preview-school p {
            color: #666;
            font-size: 14px;
        }

        .preview-info {
            margin-top: 20px;
        }

        .preview-info div {
            margin-bottom: 10px;
            font-size: 14px;
            color: #444;
        }

        .social-preview {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .social-preview i {
            font-size: 22px;
            color: #0b6b61;
        }

        .form-group {
            margin-bottom: 18px;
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
            resize: vertical;
            min-height: 120px;
        }

        .btn-save {
            background: #0b6b61;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-save:hover {
            background: #09554d;
        }

        .section-title {
            margin: 25px 0 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #eee;
            color: #0b6b61;
        }

        @media(max-width:900px) {

            .kontak-grid {
                grid-template-columns: 1fr;
            }

        }
    </style>

</head>

<body>

    <?php include '../sidebar.php'; ?>

    <div class="main">

        <div class="page-title">
            <h1>Kontak & Footer</h1>
            <p>Kelola informasi kontak, footer dan media sosial website.</p>
        </div>

        <div class="kontak-card">

            <div class="kontak-grid">

                <!-- PREVIEW -->

                <div class="preview-box">

                    <h3>Preview</h3>

                    <div class="logo-preview">

                        <?php if (!empty($data['logo'])): ?>

                            <img src="../../assets/images/<?= $data['logo']; ?>">

                        <?php endif; ?>

                    </div>

                    <div class="preview-school">

                        <h4>
                            <?= $data['nama_sekolah']; ?>
                        </h4>

                        <p>
                            <?= $data['tagline']; ?>
                        </p>

                    </div>

                    <div class="preview-info">

                        <div>
                            <i class="fa-solid fa-location-dot"></i>
                            <?= $data['alamat_footer']; ?>
                        </div>

                        <div>
                            <i class="fa-solid fa-envelope"></i>
                            <?= $data['email']; ?>
                        </div>

                        <div>
                            <i class="fa-solid fa-phone"></i>
                            <?= $data['telepon']; ?>
                        </div>

                    </div>

                    <div class="social-preview">

                        <i class="fab fa-facebook"></i>
                        <i class="fab fa-instagram"></i>
                        <i class="fab fa-tiktok"></i>
                        <i class="fab fa-youtube"></i>

                    </div>

                </div>

                <!-- FORM -->

                <div>

                    <form action="proses-kontak.php" method="POST" enctype="multipart/form-data">

                        <input type="hidden" name="id" value="<?= $data['id']; ?>">

                        <h3 class="section-title">
                            Informasi Sekolah
                        </h3>

                        <div class="form-group">
                            <label>Logo Sekolah</label>
                            <input type="file" name="logo">
                        </div>

                        <div class="form-group">
                            <label>Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" value="<?= $data['nama_sekolah']; ?>">
                        </div>

                        <div class="form-group">
                            <label>Tagline</label>
                            <input type="text" name="tagline" value="<?= $data['tagline']; ?>">
                        </div>

                        <h3 class="section-title">
                            Kontak
                        </h3>

                        <div class="form-group">
                            <label>Alamat Kontak</label>
                            <textarea name="alamat_kontak"><?= $data['alamat_kontak']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Alamat Footer</label>
                            <textarea name="alamat_footer"><?= $data['alamat_footer']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= $data['email']; ?>">
                        </div>

                        <div class="form-group">
                            <label>Telepon</label>
                            <input type="text" name="telepon" value="<?= $data['telepon']; ?>">
                        </div>

                        <h3 class="section-title">
                            Google Maps
                        </h3>

                        <div class="form-group">
                            <label>Link Google Maps</label>

                            <input type="text" name="maps" value="<?= $data['maps']; ?>">

                            <small>
                                Contoh:
                                https://maps.app.goo.gl/xxxxx
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Google Maps Embed</label>

                            <textarea name="maps_embed" rows="5"><?= $data['maps_embed']; ?></textarea>

                            <small>
                                Isi dengan URL embed Google Maps.
                            </small>
                        </div>

                        <h3 class="section-title">
                            Media Sosial
                        </h3>

                        <div class="form-group">
                            <label>Facebook</label>
                            <input type="text" name="facebook" value="<?= $data['facebook']; ?>">
                        </div>

                        <div class="form-group">
                            <label>Instagram</label>
                            <input type="text" name="instagram" value="<?= $data['instagram']; ?>">
                        </div>

                        <div class="form-group">
                            <label>TikTok</label>
                            <input type="text" name="tiktok" value="<?= $data['tiktok']; ?>">
                        </div>

                        <div class="form-group">
                            <label>Youtube</label>
                            <input type="text" name="youtube" value="<?= $data['youtube']; ?>">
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