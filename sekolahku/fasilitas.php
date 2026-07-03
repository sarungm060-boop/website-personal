<?php

include __DIR__ . '/config/koneksi.php';


$query = mysqli_query(
   $conn,
   "SELECT * FROM fasilitas LIMIT 1"
);


$data = mysqli_fetch_assoc($query);


if (!$data) {

   die("Data fasilitas belum tersedia.");

}

?>


<!DOCTYPE html>
<html lang="id">

<head>

   <meta charset="UTF-8">

   <meta name="viewport" content="width=device-width, initial-scale=1.0">


   <title>
      Fasilitas <?= $data['nama_sekolah']; ?>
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


   .fasilitas-hero {


      padding: 130px 20px;


      text-align: center;


      color: white;


      background:

         linear-gradient(135deg,
            #064d45,
            #0b6b61);


   }


   .fasilitas-hero h1 {


      font-size: 60px;

      margin-bottom: 20px;


   }


   .fasilitas-hero p {


      font-size: 20px;

      max-width: 850px;

      margin: auto;

      opacity: .9;


   }





   /* STAT */


   .fasilitas-stats {


      width: 90%;

      max-width: 1200px;

      margin: -70px auto 80px;


      display: grid;

      grid-template-columns: repeat(4, 1fr);

      gap: 25px;


      position: relative;


   }



   .stat-box {


      background: white;


      padding: 35px;


      border-radius: 25px;


      text-align: center;


      box-shadow:
         0 15px 35px rgba(0, 0, 0, .08);


   }



   .stat-box i {


      font-size: 40px;

      color: #0b6b61;

      margin-bottom: 15px;


   }



   .stat-box h2 {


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







   /* FASILITAS */


   .fasilitas-section {


      width: 90%;

      max-width: 1200px;

      margin: auto;

      padding-bottom: 100px;


   }



   .fasilitas-item {


      display: flex;

      align-items: center;

      gap: 50px;

      margin-bottom: 80px;


   }



   .fasilitas-item.reverse {


      flex-direction: row-reverse;


   }



   .fasilitas-img {


      flex: 1;

   }



   .fasilitas-img img {


      width: 100%;

      height: 350px;

      object-fit: cover;

      border-radius: 25px;


   }



   .fasilitas-content {


      flex: 1;

   }



   .fasilitas-content h3 {


      font-size: 38px;

      color: #0b6b61;

      margin-bottom: 20px;


   }



   .fasilitas-content p {


      line-height: 2;

      color: #64748b;


   }





   /* GALERI */


   .gallery {


      background: white;

      padding: 100px 0;


   }



   .gallery-grid {


      width: 90%;

      max-width: 1200px;

      margin: auto;


      display: grid;

      grid-template-columns: repeat(4, 1fr);

      gap: 20px;


   }



   .gallery-item img {


      width: 100%;

      height: 260px;

      object-fit: cover;

      border-radius: 20px;


   }







   /* LINGKUNGAN */


   .lingkungan {


      padding: 100px 0;


   }



   .lingkungan-grid {


      width: 90%;

      max-width: 1200px;

      margin: auto;


      display: grid;

      grid-template-columns: repeat(4, 1fr);

      gap: 25px;


   }



   .lingkungan-card {


      background: white;

      padding: 35px;

      border-radius: 25px;

      text-align: center;


      box-shadow:

         0 10px 30px rgba(0, 0, 0, .08);


   }



   .lingkungan-card i {


      font-size: 40px;

      color: #0b6b61;

      margin-bottom: 20px;


   }





   @media(max-width:900px) {


      .fasilitas-stats,
      .gallery-grid,
      .lingkungan-grid {


         grid-template-columns: 1fr;


      }



      .fasilitas-item,
      .fasilitas-item.reverse {


         flex-direction: column;


      }


      .fasilitas-hero h1 {


         font-size: 40px;


      }



   }
</style>




<body>




   <?php include 'components/navbar.php'; ?>





   <section class="fasilitas-hero">


      <h1>

         Fasilitas Sekolah

      </h1>


      <p>

         <?= $data['deskripsi']; ?>

      </p>


   </section>






   <section class="fasilitas-stats">



      <div class="stat-box">

         <i class="fa-solid fa-school"></i>

         <h2><?= $data['ruang_kelas']; ?></h2>

         <p>Ruang Kelas</p>

      </div>




      <div class="stat-box">

         <i class="fa-solid fa-book"></i>

         <h2><?= $data['perpustakaan']; ?></h2>

         <p>Perpustakaan</p>

      </div>




      <div class="stat-box">

         <i class="fa-solid fa-computer"></i>

         <h2><?= $data['lab']; ?></h2>

         <p>Lab Komputer</p>

      </div>




      <div class="stat-box">

         <i class="fa-solid fa-futbol"></i>

         <h2><?= $data['lapangan']; ?></h2>

         <p>Lapangan</p>

      </div>



   </section>







   <section class="fasilitas-section">


      <div class="section-title">

         <h2>

            Fasilitas Unggulan

         </h2>


         <p>

            Sarana terbaik untuk mendukung pembelajaran

         </p>


      </div>





      <div class="fasilitas-item">


         <div class="fasilitas-img">

            <img src="/sekolahku/assets/images/<?= $data['foto_fasilitas1']; ?>">

         </div>



         <div class="fasilitas-content">


            <h3>

               <?= $data['judul_fasilitas1']; ?>

            </h3>


            <p>

               <?= $data['deskripsi_fasilitas1']; ?>

            </p>


         </div>


      </div>







      <div class="fasilitas-item reverse">


         <div class="fasilitas-img">


            <img src="/sekolahku/assets/images/<?= $data['foto_fasilitas2']; ?>">


         </div>



         <div class="fasilitas-content">


            <h3>

               <?= $data['judul_fasilitas2']; ?>

            </h3>


            <p>

               <?= $data['deskripsi_fasilitas2']; ?>

            </p>


         </div>


      </div>





   </section>







   <section class="gallery">


      <div class="section-title">

         <h2>

            Galeri Fasilitas

         </h2>


      </div>




      <div class="gallery-grid">



         <?php for ($i = 1; $i <= 4; $i++): ?>


            <div class="gallery-item">


               <img src="/sekolahku/assets/images/<?= $data['galeri' . $i]; ?>">


            </div>


         <?php endfor; ?>



      </div>


   </section>







   <section class="lingkungan">


      <div class="section-title">

         <h2>

            Lingkungan Sekolah

         </h2>


      </div>





      <div class="lingkungan-grid">



         <div class="lingkungan-card">

            <i class="fa-solid fa-tree"></i>

            <h4><?= $data['lingkungan1']; ?></h4>

            <p>Lingkungan nyaman dan hijau.</p>

         </div>




         <div class="lingkungan-card">

            <i class="fa-solid fa-shield"></i>

            <h4><?= $data['lingkungan2']; ?></h4>

            <p>Area sekolah aman.</p>

         </div>





         <div class="lingkungan-card">

            <i class="fa-solid fa-heart"></i>

            <h4><?= $data['lingkungan3']; ?></h4>

            <p>Mendukung perkembangan siswa.</p>

         </div>





         <div class="lingkungan-card">

            <i class="fa-solid fa-star"></i>

            <h4><?= $data['lingkungan4']; ?></h4>

            <p>Fasilitas terus berkembang.</p>

         </div>



      </div>



   </section>







   <?php include 'components/footer.php'; ?>





</body>

</html>