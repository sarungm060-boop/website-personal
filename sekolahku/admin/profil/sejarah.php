<?php

session_start();


if (!isset($_SESSION['admin_id'])) {

    header("Location: ../../auth/login.php");
    exit;

}


include '../../config/koneksi.php';



$query = mysqli_query(
    $conn,
    "SELECT * FROM sejarah WHERE id=1"
);


$data = mysqli_fetch_assoc($query);


?>


<!DOCTYPE html>

<html lang="id">


<head>


    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Kelola Sejarah Sekolah</title>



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

            display: flex;

            background: #f4f7fa;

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

        }



        .page-title p {

            color: #666;

        }






        .card {

            background: white;

            padding: 35px;

            border-radius: 25px;

            box-shadow:
                0 5px 20px rgba(0, 0, 0, .08);

        }




        .grid {

            display: grid;

            grid-template-columns: 350px 1fr;

            gap: 35px;

        }




        .preview {

            background: #f8fafc;

            padding: 30px;

            border-radius: 20px;

            text-align: center;

        }



        .preview i {

            font-size: 70px;

            color: #0b6b61;

            margin-bottom: 20px;

        }



        .preview h3 {

            color: #0b6b61;

            margin-bottom: 15px;

        }



        .preview p {

            color: #666;

            line-height: 1.8;

        }






        .form-group {

            margin-bottom: 20px;

        }



        label {

            display: block;

            font-weight: 600;

            margin-bottom: 8px;

        }



        input,
        textarea {


            width: 100%;

            padding: 13px 15px;

            border: 1px solid #ddd;

            border-radius: 12px;

            outline: none;

        }



        textarea {

            height: 250px;

            resize: vertical;

        }




        button {


            background: #0b6b61;

            color: white;

            border: none;

            padding: 14px 25px;

            border-radius: 12px;

            cursor: pointer;

            font-weight: 600;

        }



        button:hover {

            background: #09554d;

        }




        @media(max-width:900px) {

            .grid {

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

                Sejarah Sekolah

            </h1>


            <p>

                Kelola informasi perjalanan dan sejarah sekolah.

            </p>


        </div>





        <div class="card">



            <div class="grid">





                <div class="preview">


                    <i class="fa-solid fa-landmark"></i>



                    <h3>

                        <?= $data['nama_sekolah']; ?>

                    </h3>



                    <p>

                        Berdiri sejak

                        <br>

                        <b>

                            <?= $data['tahun_berdiri']; ?>

                        </b>

                    </p>



                </div>







                <div>


                    <form action="proses-sejarah.php" method="POST">



                        <input type="hidden" name="id" value="<?= $data['id']; ?>">





                        <div class="form-group">

                            <label>

                                Nama Sekolah

                            </label>


                            <input type="text" name="nama_sekolah" value="<?= $data['nama_sekolah']; ?>">


                        </div>





                        <div class="form-group">

                            <label>

                                Tahun Berdiri

                            </label>


                            <input type="text" name="tahun_berdiri" value="<?= $data['tahun_berdiri']; ?>">


                        </div>







                        <div class="form-group">


                            <label>

                                Sejarah Sekolah

                            </label>


                            <textarea name="sejarah">

<?= $data['sejarah']; ?>

</textarea>


                        </div>






                        <button type="submit">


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