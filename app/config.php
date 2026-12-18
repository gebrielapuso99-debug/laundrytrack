<?php
$host = "db";
$user = "root";
$pass = "root";
$db   = "db_laundry";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>