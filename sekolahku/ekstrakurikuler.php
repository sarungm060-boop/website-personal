<?php

include __DIR__ . '/config/koneksi.php';


$query = mysqli_query(
    $conn,
    "SELECT * FROM ekstrakurikuler LIMIT 1"
);


$data = mysqli_fetch_assoc($query);



if (!$data) {

    die("Data ekstrakurikuler belum tersedia.");

}


$jadwal = explode("\n", $data['jadwal']);

$prestasi = explode("\n", $data['prestasi']);

?>


<!DOCTYPE html>
<html lang="id">


<head>


    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>
        Ekstrakurikuler
        <?= $data['nama_sekolah']; ?>
    </title>



    <link rel="stylesheet" href="/sekolahku/assets/css/style.css">



    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


</head>



<style>
    * {

        margin: 0;
        padding: 0;
        box-sizing: border-box;

        font-family: 'Poppins', sans-serif;

    }



    body {

        background: #f5f7fa;

    }



    /* HERO */

    .ekskul-hero {


        padding: 140px 20px;


        text-align: center;


        color: white;


        background:


            linear-gradient(135deg,
                #064d45,
                #0b6b61);


    }



    .ekskul-hero h1 {


        font-size: 65px;

        margin-bottom: 20px;


    }


    .ekskul-hero p {


        font-size: 20px;

        max-width: 850px;

        margin: auto;


    }





    /* STAT */

    .stats {


        padding: 80px 0;


    }


    .stats-container {


        width: 90%;

        max-width: 1200px;

        margin: auto;


        display: grid;

        grid-template-columns: repeat(4, 1fr);

        gap: 25px;


    }


    .stat-card {


        background: white;

        padding: 35px;


        border-radius: 25px;


        text-align: center;


        box-shadow:

            0 10px 30px rgba(0, 0, 0, .08);


    }


    .stat-card i {


        font-size: 40px;

        color: #0b6b61;

        margin-bottom: 15px;


    }


    .stat-card h2 {


        font-size: 40px;

        color: #0b6b61;


    }





    /* TITLE */


    .section-title {


        text-align: center;

        margin-bottom: 60px;


    }


    .section-title h2 {


        font-size: 45px;

        color: #0b6b61;


    }


    .section-title p {


        color: #6b7280;

        margin-top: 10px;


    }







    /* EKSKUL UNGGULAN */


    .ekskul-section {


        width: 90%;

        max-width: 1200px;

        margin: auto;

        padding-bottom: 100px;


    }



    .ekskul-item {


        display: flex;

        align-items: center;

        gap: 50px;

        margin-bottom: 80px;


    }



    .ekskul-item.reverse {


        flex-direction: row-reverse;


    }



    .ekskul-img {


        flex: 1;

    }



    .ekskul-img img {


        width: 100%;

        height: 350px;

        object-fit: cover;

        border-radius: 25px;


        box-shadow:

            0 15px 35px rgba(0, 0, 0, .1);


    }



    .ekskul-content {


        flex: 1;


    }



    .ekskul-content h3 {


        font-size: 38px;

        color: #0b6b61;

        margin-bottom: 20px;


    }



    .ekskul-content p {


        line-height: 2;

        color: #64748b;


    }







    /* JADWAL */


    .jadwal {


        padding: 100px 0;

        background: white;


    }


    .timeline {


        width: 80%;

        margin: auto;


    }


    .timeline-item {


        display: flex;

        gap: 25px;


        padding: 25px;


        margin-bottom: 20px;


        background: #f8fafc;


        border-radius: 20px;


    }


    .hari {


        width: 120px;

        font-weight: 700;

        color: #0b6b61;


    }






    /* GALERI */


    .galeri {


        padding: 100px 0;


    }



    .galeri-grid {


        width: 90%;

        max-width: 1200px;

        margin: auto;


        display: grid;

        grid-template-columns: repeat(4, 1fr);

        gap: 20px;


    }



    .galeri-item img {


        width: 100%;

        height: 250px;

        object-fit: cover;

        border-radius: 20px;


    }







    /* PRESTASI */


    .prestasi {


        padding: 100px 0;

        background: white;


    }



    .prestasi-container {


        width: 90%;

        max-width: 1200px;

        margin: auto;


    }



    .prestasi-card {


        background: #f8fafc;

        padding: 25px;

        border-radius: 20px;

        margin-bottom: 20px;

        display: flex;

        gap: 20px;


    }



    .prestasi-card i {


        font-size: 40px;

        color: #f59e0b;


    }







    @media(max-width:900px) {


        .stats-container {


            grid-template-columns: 1fr;


        }



        .ekskul-item,
        .ekskul-item.reverse {


            flex-direction: column;


        }



        .galeri-grid {


            grid-template-columns: 1fr;


        }



        .ekskul-hero h1 {


            font-size: 40px;


        }


    }
</style>





<body>



    <?php include 'components/navbar.php'; ?>





    <section class="ekskul-hero">


        <h1>

            Ekstrakurikuler

        </h1>


        <p>

            <?= $data['deskripsi']; ?>

        </p>


    </section>









    <section class="stats">


        <div class="stats-container">



            <div class="stat-card">

                <i class="fa-solid fa-users"></i>

                <h2>
                    <?= $data['jumlah_peserta']; ?>
                </h2>

                <p>Peserta Aktif</p>

            </div>




            <div class="stat-card">

                <i class="fa-solid fa-trophy"></i>

                <h2>
                    <?= $data['jumlah_prestasi']; ?>
                </h2>

                <p>Prestasi</p>

            </div>




            <div class="stat-card">

                <i class="fa-solid fa-star"></i>

                <h2>
                    <?= $data['jumlah_ekskul']; ?>
                </h2>

                <p>Ekstrakurikuler</p>

            </div>




            <div class="stat-card">

                <i class="fa-solid fa-user-tie"></i>

                <h2>
                    <?= $data['jumlah_pembina']; ?>
                </h2>

                <p>Pembina</p>

            </div>



        </div>

    </section>








    <section class="ekskul-section">


        <div class="section-title">

            <h2>
                Ekstrakurikuler Unggulan
            </h2>


            <p>
                Kegiatan pengembangan minat dan bakat siswa
            </p>


        </div>






        <?php for ($i = 1; $i <= 4; $i++): ?>


            <div class="ekskul-item <?= $i % 2 == 0 ? 'reverse' : ''; ?>">



                <div class="ekskul-img">


                    <img src="/sekolahku/assets/images/<?= $data['foto_ekskul' . $i]; ?>">


                </div>





                <div class="ekskul-content">


                    <h3>

                        <?= $data['judul_ekskul' . $i]; ?>

                    </h3>



                    <p>

                        <?= $data['deskripsi_ekskul' . $i]; ?>

                    </p>



                </div>



            </div>



        <?php endfor; ?>



    </section>








    <section class="jadwal">


        <div class="section-title">

            <h2>

                Jadwal Kegiatan

            </h2>

        </div>





        <div class="timeline">


            <?php foreach ($jadwal as $j):


                $pecah = explode("|", $j);


                ?>



                <div class="timeline-item">


                    <div class="hari">

                        <?= $pecah[0]; ?>

                    </div>


                    <div>

                        <?= $pecah[1] ?? ''; ?>

                    </div>


                </div>



            <?php endforeach; ?>



        </div>


    </section>









    <section class="galeri">


        <div class="section-title">

            <h2>

                Galeri Kegiatan

            </h2>


        </div>





        <div class="galeri-grid">


            <?php for ($i = 1; $i <= 4; $i++): ?>


                <div class="galeri-item">


                    <img src="/sekolahku/assets/images/<?= $data['galeri' . $i]; ?>">


                </div>


            <?php endfor; ?>


        </div>


    </section>









    <section class="prestasi">


        <div class="section-title">

            <h2>

                Prestasi Ekstrakurikuler

            </h2>

        </div>




        <div class="prestasi-container">



            <?php foreach ($prestasi as $p): ?>


                <div class="prestasi-card">


                    <i class="fa-solid fa-trophy"></i>


                    <div>

                        <?= $p; ?>

                    </div>


                </div>


            <?php endforeach; ?>



        </div>


    </section>







    <?php include 'components/footer.php'; ?>



</body>

</html>