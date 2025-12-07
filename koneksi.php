<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "student_track";
$koneksi = mysqli_connect($host, $username, $password, $dbname);
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>