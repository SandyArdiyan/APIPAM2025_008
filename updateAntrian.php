<?php
error_reporting(0);
header('Content-Type: application/json');
include('koneksi.php');

// 1. Tangkap ID dari URL (Sesuai @Query("id") di Kotlin)
$id = isset($_GET['id']) ? $_GET['id'] : '';

// 2. Tangkap Data JSON dari Body (Sesuai @Body di Kotlin)
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

if (empty($id) || empty($input)) {
    echo json_encode(["status" => "gagal", "pesan" => "Data tidak lengkap"]);
    exit();
}

$namaPasien = $input['namaPasien'];
$noRekamMedis = $input['noRekamMedis'];
$alamat = $input['alamat'];
$poli = $input['poli'];
$tanggal = $input['tanggal'];
// Handle nilai NULL untuk dokter dan status
$dokter = isset($input['dokter']) ? $input['dokter'] : NULL;
$status = isset($input['status']) ? $input['status'] : 'Menunggu';

// 3. Query Update
$query = "UPDATE antrian SET 
            namaPasien='$namaPasien', 
            noRekamMedis='$noRekamMedis', 
            alamat='$alamat', 
            poli='$poli', 
            tanggal='$tanggal', 
            dokter='$dokter', 
            status='$status' 
          WHERE id='$id'";

if (mysqli_query($con, $query)) {
    echo json_encode(["status" => "sukses"]);
} else {
    echo json_encode(["status" => "gagal", "pesan" => mysqli_error($con)]);
}

mysqli_close($con);
?>