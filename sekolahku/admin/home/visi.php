<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include '../../config/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM visi LIMIT 1");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data visi belum tersedia.");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Visi & Misi</title>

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

        /* HEADER */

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

        .visi-card {
            background: white;
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
        }

        .visi-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 35px;
        }

        /* PREVIEW */

        .preview-box {
            background: #f8fafc;
            border-radius: 20px;
            padding: 30px;
        }

        .preview-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .preview-header i {
            font-size: 55px;
            color: #0b6b61;
            margin-bottom: 15px;
        }

        .preview-header h3 {
            color: #0b6b61;
            font-size: 22px;
            margin-bottom: 10px;
        }

        .preview-school {
            font-weight: 600;
            color: #111827;
            line-height: 1.5;
        }

        .preview-tagline {
            margin-top: 15px;
            padding: 15px;
            background: white;
            border-radius: 12px;
            color: #666;
            font-style: italic;
            font-size: 14px;
        }

        .preview-section {
            margin-top: 25px;
        }

        .preview-section h4 {
            color: #0b6b61;
            margin-bottom: 10px;
        }

        .preview-section p {
            font-size: 14px;
            line-height: 1.8;
            color: #555;
        }

        .preview-section ul {
            padding-left: 20px;
        }

        .preview-section li {
            margin-bottom: 8px;
            font-size: 14px;
            color: #555;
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
            resize: vertical;
            min-height: 120px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #0b6b61;
            box-shadow: 0 0 0 4px rgba(11, 107, 97, .1);
        }

        .note {
            font-size: 13px;
            color: #6b7280;
            margin-top: 8px;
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

        /* RESPONSIVE */

        @media(max-width:900px) {

            .visi-grid {
                grid-template-columns: 1fr;
            }

        }
    </style>

</head>

<body>

    <?php include '../sidebar.php'; ?>

    <div class="main">

        <div class="page-title">
            <h1>Visi & Misi Sekolah</h1>
            <p>Kelola nama sekolah, tagline, visi, dan misi yang tampil pada website.</p>
        </div>

        <div class="visi-card">

            <div class="visi-grid">

                <!-- PREVIEW -->

                <div class="preview-box">

                    <div class="preview-header">

                        <i class="fa-solid fa-school"></i>

                        <h3>Preview Website</h3>

                        <div class="preview-school">
                            <?= htmlspecialchars($data['nama_sekolah']); ?>
                        </div>

                        <div class="preview-tagline">
                            "<?= htmlspecialchars($data['tagline']); ?>"
                        </div>

                    </div>

                    <div class="preview-section">

                        <h4>
                            <i class="fa-solid fa-eye"></i>
                            Visi
                        </h4>

                        <p>
                            <?= nl2br(htmlspecialchars($data['visi'])); ?>
                        </p>

                    </div>

                    <div class="preview-section">

                        <h4>
                            <i class="fa-solid fa-bullseye"></i>
                            Misi
                        </h4>

                        <ul>

                            <?php
                            $misi = explode("\n", $data['misi']);

                            foreach ($misi as $item) {

                                if (trim($item) != '') {

                                    echo "<li>" . htmlspecialchars(trim($item)) . "</li>";

                                }

                            }
                            ?>

                        </ul>

                    </div>

                </div>

                <!-- FORM -->

                <div>

                    <form action="proses-visi.php" method="POST">

                        <input type="hidden" name="id" value="<?= $data['id']; ?>">

                        <div class="form-group">

                            <label>Nama Sekolah</label>

                            <input type="text" name="nama_sekolah"
                                value="<?= htmlspecialchars($data['nama_sekolah']); ?>" required>

                        </div>

                        <div class="form-group">

                            <label>Tagline</label>

                            <input type="text" name="tagline" value="<?= htmlspecialchars($data['tagline']); ?>"
                                required>

                        </div>

                        <div class="form-group">

                            <label>Visi</label>

                            <textarea name="visi" required><?= htmlspecialchars($data['visi']); ?></textarea>

                        </div>

                        <div class="form-group">

                            <label>Misi</label>

                            <textarea name="misi" required><?= htmlspecialchars($data['misi']); ?></textarea>

                            <div class="note">
                                Tuliskan satu misi per baris agar otomatis menjadi poin di website.
                            </div>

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