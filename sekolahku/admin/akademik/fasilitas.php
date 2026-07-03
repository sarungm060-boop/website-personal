<?php

session_start();


if (!isset($_SESSION['admin_id'])) {

    header("Location: ../../auth/login.php");

    exit;

}


include '../../config/koneksi.php';



$query = mysqli_query(
    $conn,
    "SELECT * FROM fasilitas WHERE id=1"
);


$data = mysqli_fetch_assoc($query);


?>



<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>Kelola Fasilitas</title>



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



        .main {

            flex: 1;

            padding: 40px;

        }



        .title {

            margin-bottom: 30px;

        }



        .title h1 {

            color: #0b6b61;

        }



        .card {

            background: white;

            padding: 35px;

            border-radius: 25px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);

        }



        .grid {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 25px;

        }



        .group {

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

            padding: 12px;

            border-radius: 12px;

            border: 1px solid #ddd;

        }



        textarea {

            height: 130px;

            resize: vertical;

        }



        img {

            width: 120px;

            height: 90px;

            object-fit: cover;

            border-radius: 15px;

            margin-top: 10px;

        }



        .full {

            grid-column: 1/3;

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



        @media(max-width:900px) {

            .grid {

                grid-template-columns: 1fr;

            }


            .full {

                grid-column: auto;

            }

        }
    </style>


</head>



<body>


    <?php include '../sidebar.php'; ?>



    <div class="main">


        <div class="title">


            <h1>

                Kelola Fasilitas Sekolah

            </h1>


            <p>

                Edit informasi fasilitas dan galeri sekolah

            </p>


        </div>







        <div class="card">



            <form action="proses-fasilitas.php" method="POST" enctype="multipart/form-data">



                <input type="hidden" name="id" value="<?= $data['id']; ?>">



                <div class="grid">





                    <div class="group">

                        <label>Nama Sekolah</label>

                        <input type="text" name="nama_sekolah" value="<?= $data['nama_sekolah']; ?>">

                    </div>





                    <div class="group">

                        <label>Deskripsi</label>

                        <textarea name="deskripsi">

<?= $data['deskripsi']; ?>

</textarea>

                    </div>






                    <div class="group">

                        <label>Ruang Kelas</label>

                        <input type="text" name="ruang_kelas" value="<?= $data['ruang_kelas']; ?>">

                    </div>



                    <div class="group">

                        <label>Perpustakaan</label>

                        <input type="text" name="perpustakaan" value="<?= $data['perpustakaan']; ?>">

                    </div>




                    <div class="group">

                        <label>Lab Komputer</label>

                        <input type="text" name="lab" value="<?= $data['lab']; ?>">

                    </div>




                    <div class="group">

                        <label>Lapangan</label>

                        <input type="text" name="lapangan" value="<?= $data['lapangan']; ?>">

                    </div>







                    <div class="group">

                        <label>Judul Fasilitas 1</label>

                        <input type="text" name="judul_fasilitas1" value="<?= $data['judul_fasilitas1']; ?>">

                    </div>



                    <div class="group">

                        <label>Foto Fasilitas 1</label>

                        <input type="file" name="foto_fasilitas1">


                        <img src="../../assets/images/<?= $data['foto_fasilitas1']; ?>">

                    </div>





                    <div class="group full">

                        <label>Deskripsi Fasilitas 1</label>

                        <textarea name="deskripsi_fasilitas1">

<?= $data['deskripsi_fasilitas1']; ?>

</textarea>

                    </div>








                    <div class="group">

                        <label>Judul Fasilitas 2</label>

                        <input type="text" name="judul_fasilitas2" value="<?= $data['judul_fasilitas2']; ?>">

                    </div>



                    <div class="group">

                        <label>Foto Fasilitas 2</label>

                        <input type="file" name="foto_fasilitas2">


                        <img src="../../assets/images/<?= $data['foto_fasilitas2']; ?>">

                    </div>



                    <div class="group full">

                        <label>Deskripsi Fasilitas 2</label>

                        <textarea name="deskripsi_fasilitas2">

<?= $data['deskripsi_fasilitas2']; ?>

</textarea>

                    </div>







                    <?php for ($i = 1; $i <= 4; $i++): ?>


                        <div class="group">


                            <label>

                                Galeri
                                <?= $i; ?>

                            </label>


                            <input type="file" name="galeri<?= $i; ?>">


                            <img src="../../assets/images/<?= $data['galeri' . $i]; ?>">



                        </div>


                    <?php endfor; ?>






                    <div class="group">

                        <label>Lingkungan 1</label>

                        <input type="text" name="lingkungan1" value="<?= $data['lingkungan1']; ?>">

                    </div>



                    <div class="group">

                        <label>Lingkungan 2</label>

                        <input type="text" name="lingkungan2" value="<?= $data['lingkungan2']; ?>">

                    </div>



                    <div class="group">

                        <label>Lingkungan 3</label>

                        <input type="text" name="lingkungan3" value="<?= $data['lingkungan3']; ?>">

                    </div>



                    <div class="group">

                        <label>Lingkungan 4</label>

                        <input type="text" name="lingkungan4" value="<?= $data['lingkungan4']; ?>">

                    </div>







                    <div class="full">


                        <button type="submit">

                            <i class="fa-solid fa-save"></i>

                            Simpan Perubahan

                        </button>


                    </div>



                </div>



            </form>



        </div>



    </div>


</body>


</html>