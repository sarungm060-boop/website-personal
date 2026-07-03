<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

$query = mysqli_query($conn, "
SELECT * FROM stats
LIMIT 1
");

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Statistik Sekolah</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background: #f4f7fa;
            font-family: Poppins, sans-serif;
            display: flex;
        }

        .main {
            flex: 1;
            padding: 40px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            color: #0b6b61;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }

        .btn-save {
            background: #0b6b61;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <?php include '../sidebar.php'; ?>

    <div class="main">

        <div class="page-title">
            <h1>Statistik Sekolah</h1>
            <p>Kelola data statistik yang tampil di halaman depan.</p>
        </div>

        <div class="card">

            <form action="proses-stats.php" method="POST">

                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                <div class="form-group">
                    <label>Jumlah Siswa</label>
                    <input type="number" name="jumlah_siswa" value="<?= $data['jumlah_siswa']; ?>">
                </div>

                <div class="form-group">
                    <label>Jumlah Guru</label>
                    <input type="number" name="jumlah_guru" value="<?= $data['jumlah_guru']; ?>">
                </div>

                <div class="form-group">
                    <label>Program Unggulan</label>
                    <input type="number" name="program_unggulan" value="<?= $data['program_unggulan']; ?>">
                </div>

                <div class="form-group">
                    <label>Akreditasi</label>
                    <input type="text" name="akreditasi" value="<?= $data['akreditasi']; ?>">
                </div>

                <button class="btn-save">
                    Simpan Perubahan
                </button>

            </form>

        </div>

    </div>

</body>

</html>