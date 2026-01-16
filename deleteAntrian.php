<?php
header("Content-Type: application/json");
include 'koneksi.php';

$id = $_GET['id'];

$query = "DELETE FROM antrian WHERE id = '$id'";

if(mysqli_query($koneksi, $query)){
    echo json_encode(array("message" => "Hapus Berhasil"));
} else {
    echo json_encode(array("message" => "Hapus Gagal"));
}
?>