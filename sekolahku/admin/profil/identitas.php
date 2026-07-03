<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}


include '../../config/koneksi.php';


$query = mysqli_query(
    $conn,
    "SELECT * FROM identitas LIMIT 1"
);


$data = mysqli_fetch_assoc($query);

?>


<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Identitas Sekolah</title>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">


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


        /* MAIN */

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

            font-size: 34px;

        }


        .page-title p {

            color: #666;

            margin-top: 8px;

        }



        /* CARD */

        .card {

            background: white;

            padding: 35px;

            border-radius: 25px;

            box-shadow:
                0 5px 20px rgba(0, 0, 0, .08);

        }



        /* GRID */


        .identitas-grid {

            display: grid;

            grid-template-columns: 350px 1fr;

            gap: 35px;

        }



        /* PREVIEW */


        .preview {

            background: #f8fafc;

            border-radius: 20px;

            padding: 25px;

        }



        .preview h3 {

            color: #0b6b61;

            margin-bottom: 25px;

            text-align: center;

        }


        .school-icon {

            width: 90px;

            height: 90px;

            margin: auto;

            border-radius: 25px;

            background: #e7faf7;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 40px;

            color: #0b6b61;

        }



        .preview h2 {

            text-align: center;

            margin-top: 20px;

            color: #0f172a;

        }


        .preview .npsn {

            text-align: center;

            color: #6b7280;

        }



        .preview-item {

            margin-top: 25px;

        }


        .preview-item i {

            color: #0b6b61;

            width: 25px;

        }



        .preview-item a {

            text-decoration: none;

            color: #0b6b61;

        }



        .preview-item p {

            color: #555;

            font-size: 14px;

            line-height: 1.7;

        }




        /* FORM */


        .form-group {

            margin-bottom: 18px;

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

            border: 1px solid #ddd;

            border-radius: 12px;

            outline: none;

        }



        textarea {

            min-height: 100px;

            resize: vertical;

        }


        input:focus,
        textarea:focus {

            border-color: #0b6b61;

        }



        /* BUTTON */


        .btn-save {

            background: #0b6b61;

            color: white;

            border: none;

            padding: 14px 30px;

            border-radius: 12px;

            cursor: pointer;

            font-weight: 600;

        }


        .btn-save:hover {

            background: #09554d;

        }




        @media(max-width:900px) {


            .identitas-grid {

                grid-template-columns: 1fr;

            }


        }
    </style>


</head>


<body>


    <?php include '../sidebar.php'; ?>



    <div class="main">


        <div class="page-title">

            <h1>
                Identitas Sekolah
            </h1>


            <p>
                Kelola informasi utama sekolah.
            </p>


        </div>



        <div class="card">


            <div class="identitas-grid">



                <!-- PREVIEW -->


                <div class="preview">


                    <h3>
                        Preview
                    </h3>


                    <div class="school-icon">

                        <i class="fa-solid fa-school"></i>

                    </div>



                    <h2>

                        <?= $data['nama_sekolah']; ?>

                    </h2>


                    <p class="npsn">

                        NPSN :
                        <?= $data['npsn']; ?>

                    </p>



                    <div class="preview-item">

                        <i class="fa-solid fa-user"></i>

                        <?= $data['nama_kepsek']; ?>


                    </div>



                    <div class="preview-item">

                        <i class="fa-solid fa-phone"></i>

                        <a href="tel:<?= $data['telepon']; ?>">

                            <?= $data['telepon']; ?>

                        </a>


                    </div>




                    <div class="preview-item">


                        <i class="fa-solid fa-envelope"></i>


                        <a href="mailto:<?= $data['email']; ?>">

                            <?= $data['email']; ?>

                        </a>


                    </div>




                    <div class="preview-item">


                        <i class="fa-solid fa-globe"></i>


                        <a href="<?= $data['website']; ?>" target="_blank">

                            <?= $data['website']; ?>

                        </a>


                    </div>



                </div>





                <!-- FORM -->


                <div>


                    <form action="proses-identitas.php" method="POST">



                        <input type="hidden" name="id" value="<?= $data['id']; ?>">



                        <div class="form-group">

                            <label>
                                Nama Sekolah
                            </label>


                            <input type="text" name="nama_sekolah" value="<?= $data['nama_sekolah']; ?>">


                        </div>



                        <div class="form-group">

                            <label>
                                NPSN
                            </label>


                            <input type="text" name="npsn" value="<?= $data['npsn']; ?>">


                        </div>



                        <div class="form-group">

                            <label>
                                Nama Kepala Sekolah
                            </label>


                            <input type="text" name="nama_kepsek" value="<?= $data['nama_kepsek']; ?>">


                        </div>




                        <div class="form-group">

                            <label>
                                Telepon
                            </label>


                            <input type="text" name="telepon" value="<?= $data['telepon']; ?>">


                        </div>



                        <div class="form-group">

                            <label>
                                Email
                            </label>


                            <input type="email" name="email" value="<?= $data['email']; ?>">


                        </div>



                        <div class="form-group">

                            <label>
                                Website
                            </label>


                            <input type="text" name="website" value="<?= $data['website']; ?>">


                        </div>




                        <div class="form-group">

                            <label>
                                Alamat Lengkap
                            </label>


                            <textarea name="alamat"><?= $data['alamat']; ?></textarea>


                        </div>




                        <div class="form-group">

                            <label>
                                Maps
                            </label>


                            <textarea name="maps"><?= $data['maps']; ?></textarea>


                        </div>




                        <div class="form-group">

                            <label>
                                Status Sekolah
                            </label>


                            <input type="text" name="status_sekolah" value="<?= $data['status_sekolah']; ?>">


                        </div>




                        <div class="form-group">

                            <label>
                                Akreditasi
                            </label>


                            <input type="text" name="akreditasi" value="<?= $data['akreditasi']; ?>">


                        </div>




                        <div class="form-group">

                            <label>
                                Tahun Berdiri
                            </label>


                            <input type="text" name="tahun_berdiri" value="<?= $data['tahun_berdiri']; ?>">


                        </div>



                        <button class="btn-save">

                            <i class="fa-solid fa-save"></i>

                            Simpan Perubahan

                        </button>



                    </form>


                </div>



            </div>


        </div>


    </div>


</body>

</html>