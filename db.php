<?php
$host = "localhost";
$user = "root"; // sesuaikan dengan user database kamu
$pass = "";     // sesuaikan juga password-nya
$db   = "mpp_kampar"; // nama database

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}
?>
