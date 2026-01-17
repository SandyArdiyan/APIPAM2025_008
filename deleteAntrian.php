<?php
header('Content-Type: application/json');
include('koneksi.php');

$id = $_GET['id'];

$query = "DELETE FROM antrian WHERE id = '$id'";

if (mysqli_query($con, $query)) {
    echo json_encode(["status" => "sukses"]);
} else {
    echo json_encode(["status" => "gagal", "pesan" => mysqli_error($con)]);
}
mysqli_close($con);
?>