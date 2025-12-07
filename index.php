<?php
session_start();
if(!isset($_SESSION['user_siswa'])) {
    header('location:login.php');
}
?>
<!DOCTYPE html>
<html>
<head> 
    <title>Student Track Smaridasa</title>
</head>
<body style="text-align:center">
    <h1>Dashboard Siswa</h1>
    <a href="index.php">Home</a>
    <a href="logout.php">Logout</a>
    <hr>
    <h3>Selamat datang, nama user</h3>
   
</body>
</html>