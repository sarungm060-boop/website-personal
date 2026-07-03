<?php

session_start();

if (!isset($_SESSION['admin_id'])) {

    header("Location: ../../auth/login.php");

    exit;

}


include '../../config/koneksi.php';


$query = mysqli_query(
    $conn,
    "SELECT * FROM ekstrakurikuler LIMIT 1"
);


$data = mysqli_fetch_assoc($query);


?>


<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Kelola Ekstrakurikuler</title>


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Poppins;
        }


        body {

            background: #f5f7fa;

            font-family: 'Poppins', sans-serif;

            display: flex;

        }



        .main {

            flex: 1;

            padding: 40px;

        }


        .card {

            background: white;

            padding: 35px;

            border-radius: 25px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);

        }



        h1 {

            color: #0b6b61;

            margin-bottom: 30px;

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

            height: 120px;

        }



        img {


            width: 130px;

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

            padding: 14px 30px;

            border-radius: 12px;

            cursor: pointer;

        }
    </style>


</head>



<body>

    <?php include '../sidebar.php'; ?>


    <div class="main">


        <h1>
            Kelola Ekstrakurikuler
        </h1>



        <div class="card">


            <form action="proses-ekstrakurikuler.php" method="POST" enctype="multipart/form-data">


                <input type="hidden" name="id" value="<?= $data['id']; ?>">



                <div class="grid">





                    <div class="group">

                        <label>Nama Sekolah</label>

                        <input type="text" name="nama_sekolah" value="<?= $data['nama_sekolah']; ?>">

                    </div>




                    <div class="group">

                        <label>Deskripsi</label>

                        <textarea name="deskripsi"><?= $data['deskripsi']; ?></textarea>

                    </div>







                    <div class="group">

                        <label>Jumlah Peserta</label>

                        <input type="text" name="jumlah_peserta" value="<?= $data['jumlah_peserta']; ?>">

                    </div>



                    <div class="group">

                        <label>Jumlah Prestasi</label>

                        <input type="text" name="jumlah_prestasi" value="<?= $data['jumlah_prestasi']; ?>">

                    </div>



                    <div class="group">

                        <label>Jumlah Ekstrakurikuler</label>

                        <input type="text" name="jumlah_ekskul" value="<?= $data['jumlah_ekskul']; ?>">

                    </div>



                    <div class="group">

                        <label>Jumlah Pembina</label>

                        <input type="text" name="jumlah_pembina" value="<?= $data['jumlah_pembina']; ?>">

                    </div>






                    <?php for ($i = 1; $i <= 4; $i++): ?>


                        <div class="group">


                            <label>
                                Judul Ekskul
                                <?= $i; ?>
                            </label>


                            <input type="text" name="judul_ekskul<?= $i; ?>" value="<?= $data['judul_ekskul' . $i]; ?>">


                        </div>



                        <div class="group">


                            <label>
                                Foto Ekskul
                                <?= $i; ?>
                            </label>


                            <input type="file" name="foto_ekskul<?= $i; ?>">



                            <img src="../../assets/images/<?= $data['foto_ekskul' . $i]; ?>">


                        </div>




                        <div class="group full">


                            <label>
                                Deskripsi Ekskul
                                <?= $i; ?>
                            </label>


                            <textarea name="deskripsi_ekskul<?= $i; ?>">

                                <?= $data['deskripsi_ekskul' . $i]; ?>

                                </textarea>


                        </div>



                    <?php endfor; ?>







                    <div class="group full">


                        <label>
                            Jadwal Kegiatan
                        </label>


                        <textarea name="jadwal">

                         <?= $data['jadwal']; ?>

                        </textarea>


                        <p>
                            Format:
                            <br>
                            Senin|Tahfidz
                            <br>
                            Selasa|Komputer
                        </p>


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







                    <div class="group full">


                        <label>
                            Prestasi
                        </label>


                        <textarea name="prestasi">

<?= $data['prestasi']; ?>

</textarea>


                        <p>
                            Pisahkan dengan enter
                        </p>


                    </div>







                    <div class="full">

                        <button type="submit">

                            Simpan Perubahan

                        </button>

                    </div>




                </div>



            </form>


        </div>



    </div>


</body>

</html>