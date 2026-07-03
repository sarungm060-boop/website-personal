<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<h1>Dashboard Admin</h1>
<a href="../auth/logout.php">Logout</a>

<a href="profil-sekolah.php">
    Kelola Profil Sekolah
</a>