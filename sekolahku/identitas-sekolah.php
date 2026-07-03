<?php

include __DIR__ . '/config/koneksi.php';


$query = mysqli_query(
  $conn,
  "SELECT * FROM identitas LIMIT 1"
);


$profil = mysqli_fetch_assoc($query);


if (!$profil) {

  die("Data identitas sekolah belum tersedia.");

}

?>


<!DOCTYPE html>

<html lang="id">


<head>


  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">


  <title>
    <?= $profil['nama_sekolah']; ?>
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


    .profile-hero {


      padding: 130px 20px;


      text-align: center;


      color: white;


      background:

        linear-gradient(135deg,
          #064d45,
          #0b6b61);


    }



    .profile-badge {


      display: inline-flex;

      align-items: center;

      gap: 10px;


      padding: 12px 25px;


      border-radius: 50px;


      background: rgba(255, 255, 255, .15);


      margin-bottom: 25px;


    }



    .profile-hero h1 {


      font-size: 60px;

      margin-bottom: 15px;


    }



    .profile-hero p {


      font-size: 20px;

      opacity: .85;


    }







    /* CONTENT */


    .profile-section {


      padding: 90px 20px;


    }



    .profile-container {


      width: 90%;

      max-width: 1200px;

      margin: auto;


    }



    .profile-card {


      background: white;


      border-radius: 30px;


      overflow: hidden;


      box-shadow:

        0 15px 40px rgba(0, 0, 0, .08);


    }




    .profile-header {


      padding: 35px;


      display: flex;


      align-items: center;


      gap: 25px;


      background:

        linear-gradient(135deg,
          #065f56,
          #0b6b61);


      color: white;


    }



    .profile-icon {


      width: 75px;

      height: 75px;


      border-radius: 20px;


      display: flex;


      align-items: center;


      justify-content: center;


      background: rgba(255, 255, 255, .15);


      font-size: 35px;


    }



    .profile-header h2 {


      font-size: 36px;


    }







    .profile-body {


      padding: 45px;


    }



    .profile-grid {


      display: grid;


      grid-template-columns: 1fr 1fr;


      gap: 40px;


    }




    .info-item {


      display: flex;


      gap: 18px;


      margin-bottom: 30px;


    }



    .info-icon {


      width: 55px;

      height: 55px;


      border-radius: 16px;


      display: flex;


      align-items: center;


      justify-content: center;


      background: #e8faf6;


      color: #0b6b61;


      font-size: 22px;


      flex-shrink: 0;


    }



    .info-text small {


      color: #6b7280;


      font-weight: 700;


    }



    .info-text h4 {


      font-size: 22px;

      margin-top: 5px;


    }



    .info-text p {


      color: #64748b;

      line-height: 1.8;


    }



    .info-text a {


      text-decoration: none;

      color: #0b6b61;


    }




    .map-btn {


      display: inline-flex;


      align-items: center;


      gap: 10px;


      margin-top: 15px;


      padding: 12px 25px;


      background: #0b6b61;


      border-radius: 15px;


      color: white !important;


    }







    /* TAMBAHAN */


    .additional-info {


      margin-top: 40px;


      border-top: 1px solid #eee;


      padding-top: 35px;


    }




    .additional-grid {


      display: grid;


      grid-template-columns: repeat(3, 1fr);


      gap: 25px;


    }




    .additional-card {


      background: #f8fafc;
      padding: 25px;
      border-radius: 20px;
    }




    .additional-card i {


      font-size: 30px;


      color: #0b6b61;


      margin-bottom: 15px;


    }




    .additional-card h4 {


      font-size: 24px;


      margin-top: 10px;


    }






    @media(max-width:900px) {



      .profile-grid,
      .additional-grid {


        grid-template-columns: 1fr;


      }



      .profile-header {


        flex-direction: column;


        text-align: center;


      }



      .profile-hero h1 {


        font-size: 40px;


      }


    }
  </style>


</head>




<body>



  <?php include 'components/navbar.php'; ?>






  <section class="profile-hero">


    <div class="profile-badge">


      <i class="fa-solid fa-school"></i>


      Profil Sekolah


    </div>




    <h1>

      Identitas Sekolah

    </h1>



    <p>

      <?= $profil['nama_sekolah']; ?>

    </p>



  </section>







  <section class="profile-section">


    <div class="profile-container">


      <div class="profile-card">





        <div class="profile-header">


          <div class="profile-icon">


            <i class="fa-solid fa-school"></i>


          </div>




          <div>


            <h2>

              <?= $profil['nama_sekolah']; ?>

            </h2>



            <p>

              NPSN :
              <?= $profil['npsn']; ?>

            </p>


          </div>


        </div>







        <div class="profile-body">



          <div class="profile-grid">





            <div>



              <div class="info-item">


                <div class="info-icon">

                  <i class="fa-solid fa-user"></i>

                </div>



                <div class="info-text">


                  <small>
                    Kepala Sekolah
                  </small>



                  <h4>

                    <?= $profil['nama_kepsek']; ?>

                  </h4>


                </div>


              </div>







              <div class="info-item">


                <div class="info-icon">

                  <i class="fa-solid fa-phone"></i>

                </div>



                <div class="info-text">


                  <small>

                    Telepon

                  </small>


                  <h4>


                    <a href="tel:<?= $profil['telepon']; ?>">


                      <?= $profil['telepon']; ?>


                    </a>


                  </h4>


                </div>


              </div>








              <div class="info-item">


                <div class="info-icon">


                  <i class="fa-solid fa-envelope"></i>


                </div>



                <div class="info-text">


                  <small>

                    Email

                  </small>


                  <h4>


                    <a href="mailto:<?= $profil['email']; ?>">


                      <?= $profil['email']; ?>


                    </a>


                  </h4>


                  <p>


                    <a href="<?= $profil['website']; ?>" target="_blank">


                      <?= $profil['website']; ?>


                    </a>


                  </p>


                </div>


              </div>



            </div>







            <div>


              <div class="info-item">


                <div class="info-icon">


                  <i class="fa-solid fa-location-dot"></i>


                </div>



                <div class="info-text">


                  <small>

                    Alamat

                  </small>


                  <p>


                    <?= nl2br($profil['alamat']); ?>


                  </p>




                  <a href="<?= $profil['maps']; ?>" target="_blank" class="map-btn">


                    <i class="fa-solid fa-map"></i>


                    Lihat Maps


                  </a>



                </div>



              </div>


            </div>





          </div>







          <div class="additional-info">


            <h3>

              <i class="fa-solid fa-circle-info"></i>

              Informasi Tambahan


            </h3>




            <br>




            <div class="additional-grid">





              <div class="additional-card">


                <i class="fa-solid fa-school"></i>


                <p>Status Sekolah</p>


                <h4>

                  <?= $profil['status_sekolah']; ?>

                </h4>


              </div>






              <div class="additional-card">


                <i class="fa-solid fa-award"></i>


                <p>Akreditasi</p>


                <h4>

                  <?= $profil['akreditasi']; ?>

                </h4>


              </div>







              <div class="additional-card">


                <i class="fa-solid fa-calendar"></i>


                <p>Tahun Berdiri</p>


                <h4>

                  <?= $profil['tahun_berdiri']; ?>

                </h4>


              </div>




            </div>


          </div>





        </div>


      </div>


    </div>


  </section>






  <?php include 'components/footer.php'; ?>



</body>


</html>