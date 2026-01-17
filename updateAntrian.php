<?php
header('Content-Type: application/json');
include('koneksi.php');

// Tangkap ID dari URL (karena di ServiceApi pake @Query("id"))
$id = $_GET['id'];

// Tangkap Data Update dari Body JSON
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

$namaPasien = $input['namaPasien'];
$noRekamMedis = $input['noRekamMedis'];
$alamat = $input['alamat'];
$poli = $input['poli'];
$tanggal = $input['tanggal'];
$dokter = isset($input['dokter']) ? $input['dokter'] : NULL;
$status = isset($input['status']) ? $input['status'] : 'Menunggu';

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