<?php
error_reporting(0);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "rumahsakit";

$con = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    // Kirim JSON error jika gagal konek
    echo json_encode(["status" => "error", "pesan" => "Gagal koneksi database"]);
    exit();
}
?>