<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

$query = mysqli_query(
    $conn,
    "SELECT * FROM sambutan WHERE id=1"
);

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Sambutan</title>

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

        /* CARD */

        .sambutan-card {
            background: white;
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .sambutan-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 35px;
        }

        /* PREVIEW */

        .preview-box {
            background: #f8fafc;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
        }

        .preview-box h3 {
            color: #0b6b61;
            margin-bottom: 20px;
        }

        .preview-box img {
            width: 220px;
            height: 220px;
            border-radius: 50%;
            object-fit: cover;
            object-position: top;
            border: 6px solid white;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, .15);
        }

        .preview-box h4 {
            margin-top: 20px;
            color: #0b6b61;
        }

        .preview-box p {
            color: #666;
            font-size: 14px;
        }

        /* FORM */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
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
            min-height: 250px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #0b6b61;
            box-shadow: 0 0 0 4px rgba(11, 107, 97, .1);
        }

        .btn-save {
            background: #0b6b61;
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: .3s;
        }

        .btn-save:hover {
            background: #09554d;
        }

        @media(max-width:900px) {

            .sambutan-grid {
                grid-template-columns: 1fr;
            }

        }
    </style>
</head>

<body>

    <?php include '../sidebar.php'; ?>

    <div class="main">

        <div class="page-title">
            <h1>Sambutan Kepala Sekolah</h1>
            <p>
                Kelola nama kepala sekolah, foto, dan isi sambutan yang tampil di website.
            </p>
        </div>

        <div class="sambutan-card">

            <div class="sambutan-grid">

                <!-- PREVIEW -->
                <div class="preview-box">

                    <h3>Preview Kepala Sekolah</h3>

                    <?php if (!empty($data['foto_kepsek'])): ?>

                        <img src="../../assets/images/<?= $data['foto_kepsek']; ?>" alt="<?= $data['nama_kepsek']; ?>">

                    <?php else: ?>

                        <img src="../../assets/images/default-user.png" alt="Kepala Sekolah">

                    <?php endif; ?>

                    <h4>
                        <?= $data['nama_kepsek']; ?>
                    </h4>

                    <p>Kepala Sekolah</p>

                </div>

                <!-- FORM -->
                <div>

                    <form action="proses-sambutan.php" method="POST" enctype="multipart/form-data">

                        <input type="hidden" name="id" value="<?= $data['id']; ?>">

                        <div class="form-group">
                            <label>Nama Kepala Sekolah</label>

                            <input type="text" name="nama_kepsek" value="<?= $data['nama_kepsek']; ?>">
                        </div>

                        <div class="form-group">
                            <label>Sambutan Kepala Sekolah</label>

                            <textarea name="sambutan"><?= $data['sambutan']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Foto Kepala Sekolah</label>

                            <input type="file" name="foto_kepsek" accept="image/*">
                        </div>

                        <button type="submit" class="btn-save">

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