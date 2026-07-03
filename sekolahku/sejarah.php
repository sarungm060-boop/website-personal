<?php

include __DIR__ . '/config/koneksi.php';


$query = mysqli_query(
    $conn,
    "SELECT * FROM sejarah LIMIT 1"
);


$sejarah = mysqli_fetch_assoc($query);



if (!$sejarah) {

    die("Data sejarah sekolah belum tersedia.");

}


?>


<!DOCTYPE html>

<html lang="id">


<head>


    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>

        <?= $sejarah['nama_sekolah']; ?>

    </title>



    <link rel="stylesheet" href="/sekolahku/assets/css/style.css">



    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">



    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">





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


        .sejarah-hero {


            padding: 130px 20px;


            text-align: center;


            color: white;


            background:

                linear-gradient(135deg,

                    #064d45,

                    #0b6b61);


        }




        .sejarah-badge {


            display: inline-flex;


            align-items: center;


            gap: 10px;


            padding: 12px 25px;


            border-radius: 50px;


            background: rgba(255, 255, 255, .15);


            margin-bottom: 25px;


        }



        .sejarah-hero h1 {


            font-size: 60px;


            margin-bottom: 15px;


        }



        .sejarah-hero p {


            font-size: 20px;


            opacity: .9;


        }







        /* CONTENT */


        .sejarah-section {


            padding: 100px 20px;


        }



        .sejarah-container {


            width: 90%;

            max-width: 1100px;

            margin: auto;


        }




        .sejarah-card {


            background: white;


            border-radius: 30px;


            padding: 45px;


            margin-top: -80px;


            position: relative;


            box-shadow:

                0 15px 40px rgba(0, 0, 0, .08);


        }






        .sejarah-header {


            display: flex;


            align-items: center;


            gap: 25px;


            margin-bottom: 35px;


        }




        .sejarah-icon {


            width: 75px;


            height: 75px;


            border-radius: 20px;


            display: flex;


            align-items: center;


            justify-content: center;


            background: #e8faf6;


            color: #0b6b61;


            font-size: 35px;


        }





        .sejarah-header h2 {


            font-size: 36px;


            color: #0b6b61;


        }



        .sejarah-header p {


            color: #64748b;


        }





        /* TAHUN */


        .tahun-box {


            background:

                linear-gradient(135deg,

                    #064d45,

                    #0b6b61);


            color: white;


            padding: 30px;


            border-radius: 25px;


            text-align: center;


            margin-bottom: 35px;


        }




        .tahun-box p {


            font-size: 18px;


        }



        .tahun-box h3 {


            font-size: 50px;


        }







        /* ISI SEJARAH */


        .sejarah-text {


            font-size: 18px;


            line-height: 2;


            color: #64748b;


            text-align: justify;


        }





        @media(max-width:768px) {


            .sejarah-hero h1 {


                font-size: 40px;


            }



            .sejarah-card {


                padding: 30px;


            }



            .sejarah-header {


                flex-direction: column;


                text-align: center;


            }



        }
    </style>



</head>




<body>



    <?php include 'components/navbar.php'; ?>






    <section class="sejarah-hero">



        <div class="sejarah-badge">


            <i class="fa-solid fa-landmark"></i>


            Sejarah Sekolah


        </div>





        <h1>


            Perjalanan Sekolah


        </h1>



        <p>


            <?= $sejarah['nama_sekolah']; ?>


        </p>



    </section>









    <section class="sejarah-section">



        <div class="sejarah-container">



            <div class="sejarah-card">





                <div class="sejarah-header">



                    <div class="sejarah-icon">


                        <i class="fa-solid fa-school"></i>


                    </div>





                    <div>


                        <h2>


                            <?= $sejarah['nama_sekolah']; ?>


                        </h2>



                        <p>


                            Sejarah dan perkembangan sekolah


                        </p>


                    </div>



                </div>







                <div class="tahun-box">


                    <p>


                        Tahun Berdiri


                    </p>



                    <h3>


                        <?= $sejarah['tahun_berdiri']; ?>


                    </h3>



                </div>







                <div class="sejarah-text">


                    <?= nl2br($sejarah['sejarah']); ?>


                </div>





            </div>



        </div>



    </section>







    <?php include 'components/footer.php'; ?>




</body>


</html>