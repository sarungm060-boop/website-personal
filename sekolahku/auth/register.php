<?php

session_start();

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Registrasi Admin</title>


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">


    <style>
        * {

            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Poppins;

        }


        body {

            height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                linear-gradient(135deg, #064d45, #0b6b61);

        }



        .card {


            background: white;

            width: 400px;

            padding: 35px;

            border-radius: 25px;

            box-shadow:
                0 15px 40px rgba(0, 0, 0, .2);


        }



        h2 {

            text-align: center;

            color: #0b6b61;

            margin-bottom: 30px;

        }



        input {


            width: 100%;

            padding: 14px;

            margin-bottom: 15px;

            border-radius: 12px;

            border: 1px solid #ddd;


        }



        button {


            width: 100%;

            padding: 14px;


            background: #0b6b61;

            color: white;


            border: none;


            border-radius: 12px;


            cursor: pointer;


            font-weight: 600;


        }



        a {


            display: block;

            text-align: center;

            margin-top: 20px;

            color: #0b6b61;

            text-decoration: none;


        }
    </style>


</head>


<body>


    <div class="card">


        <h2>

            Registrasi Admin

        </h2>



        <form action="proses-register.php" method="POST">



            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>



            <input type="text" name="username" placeholder="Username" required>




            <input type="password" name="password" placeholder="Password" required>




            <button type="submit">

                Daftar

            </button>



        </form>



        <a href="login.php">

            Kembali Login

        </a>



    </div>



</body>


</html>