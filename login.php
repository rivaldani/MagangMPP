<?php
session_start();
include "koneksi.php"; // koneksi ke database

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
  $user = mysqli_fetch_assoc($result);

  if ($user['password'] == $password) {
    $_SESSION['username'] = $user['username'];
    echo "<script>alert('Login berhasil!'); window.location.href = 'index.php';</script>";
  } else {
    echo "<script>alert('Password salah!'); window.location.href = 'index.php';</script>";
  }
} else {
  echo "<script>alert('Username tidak ditemukan!'); window.location.href = 'index.php';</script>";
}
?>
