<?php
require_once "db.php";

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password) VALUES (?, ?)";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);

echo "User berhasil ditambahkan.";
?>
