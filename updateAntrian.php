<?php
header('Content-Type: application/json');
include 'koneksi.php';

// Ambil data JSON dari Android
$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, TRUE); // Decode JSON

// Cek apakah data masuk
if (isset($data['id'])) {
    $id = $data['id'];
    $nama_pasien = $data['namaPasien']; // Sesuaikan dengan @SerialName di Kotlin
    $no_rekam_medis = $data['noRekamMedis'];
    $poli = $data['poli'];
    $alamat = $data['alamat'];
    $tanggal = $data['tanggal'];
    $dokter = $data['dokter'];
    $status = $data['status']; // INI YANG PENTING

    $sql = "UPDATE antrian SET 
            nama_pasien = '$nama_pasien', 
            no_rekam_medis = '$no_rekam_medis', 
            poli = '$poli', 
            alamat = '$alamat', 
            tanggal = '$tanggal',
            dokter = '$dokter',
            status = '$status' 
            WHERE id = '$id'";

    if ($koneksi->query($sql) === TRUE) {
        echo json_encode(["status" => "Berhasil", "message" => "Data berhasil diupdate"]);
    } else {
        echo json_encode(["status" => "Gagal", "message" => "Error: " . $koneksi->error]);
    }
} else {
    echo json_encode(["status" => "Gagal", "message" => "Data tidak lengkap"]);
}

$koneksi->close();
?>