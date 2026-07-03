<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM profil_sekolah LIMIT 1");
$profil = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Sekolah</title>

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
            background: #f5f7fa;
            display: flex;
        }

        /* =========================
   MAIN CONTENT
========================= */

        .main {
            flex: 1;
            padding: 40px;
        }

        /* =========================
   PAGE HEADER
========================= */

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            color: #0b6b61;
            font-size: 34px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 15px;
        }

        /* =========================
   CARD
========================= */

        .card {
            background: white;
            border-radius: 25px;
            padding: 35px;

            box-shadow:
                0 5px 20px rgba(0, 0, 0, .08);
        }

        /* =========================
   FORM
========================= */

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            font-size: 15px;
            transition: .3s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #0b6b61;
            box-shadow: 0 0 0 4px rgba(11, 107, 97, .1);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        /* =========================
   BUTTON
========================= */

        .btn-save {
            margin-top: 10px;

            background: #0b6b61;
            color: white;

            border: none;

            padding: 14px 30px;

            border-radius: 12px;

            cursor: pointer;

            font-size: 15px;
            font-weight: 600;

            transition: .3s;
        }

        .btn-save:hover {
            background: #09554d;
            transform: translateY(-2px);
        }

        /* =========================
   RESPONSIVE
========================= */

        @media(max-width:768px) {

            .main {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-group.full {
                grid-column: 1 / -1;
            }

            .form-group.full textarea {
                min-height: 220px;
            }

        }
    </style>
</head>

<body>

    <?php include 'components/sidebar.php'; ?>

    <div class="main">

        <div class="page-header">
            <h1>Profil Sekolah</h1>
            <p>
                Kelola informasi utama sekolah yang tampil di website.
            </p>
        </div>

        <div class="card">

            <form action="update-profil.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= $profil['id']; ?>">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Sekolah</label>
                        <input type="text" name="nama_sekolah" value="<?= $profil['nama_sekolah']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" name="telepon" value="<?= $profil['telepon']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea name="alamat"><?= $profil['alamat']; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= $profil['email']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Visi Sekolah</label>

                        <textarea name="visi" rows="5"><?= $profil['visi']; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Misi Sekolah</label>

                        <textarea name="misi" rows="8"
                            placeholder="Satu misi per baris"><?= $profil['misi']; ?></textarea>

                        <small style="color:#6b7280;">
                            Tulis satu misi pada setiap baris.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Nama Kepala Sekolah</label>

                        <input type="text" name="nama_kepsek" value="<?= $profil['nama_kepsek']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Foto Kepala Sekolah</label>

                        <input type="file" name="foto_kepsek">
                    </div>

                    <div class="form-group full">
                        <label>Sambutan Kepala Sekolah</label>

                        <textarea name="sambutan" rows="10"><?= $profil['sambutan']; ?></textarea>
                    </div>

                </div>

                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>

            </form>

        </div>

    </div>

</body>

</html>