<?php
header('Content-Type: application/json');
include('koneksi.php');

// Tangkap input JSON
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

// Ambil data sesuai nama variabel di Antrian.kt
$namaPasien = $input['namaPasien'];
$noRekamMedis = $input['noRekamMedis'];
$alamat = $input['alamat'];
$poli = $input['poli'];
$tanggal = $input['tanggal'];
$dokter = isset($input['dokter']) ? $input['dokter'] : NULL;
$status = isset($input['status']) ? $input['status'] : 'Menunggu';

$query = "INSERT INTO antrian (namaPasien, noRekamMedis, alamat, poli, tanggal, dokter, status) 
          VALUES ('$namaPasien', '$noRekamMedis', '$alamat', '$poli', '$tanggal', '$dokter', '$status')";

if (mysqli_query($con, $query)) {
    echo json_encode(["status" => "sukses"]);
} else {
    echo json_encode(["status" => "gagal", "pesan" => mysqli_error($con)]);
}
mysqli_close($con);
?>