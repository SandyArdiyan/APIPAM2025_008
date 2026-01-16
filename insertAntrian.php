<?php
header("Content-Type: application/json");
include 'koneksi.php';

// Menerima data JSON dari Android
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if(isset($data['namaPasien']) && isset($data['noRekamMedis'])) {
    $nama = $data['namaPasien'];
    $norm = $data['noRekamMedis'];
    $alamat = $data['alamat'];
    $poli = $data['poli'];
    $tanggal = $data['tanggal'];

    $query = "INSERT INTO antrian (nama_pasien, no_rekam_medis, alamat, poli, tanggal) 
              VALUES ('$nama', '$norm', '$alamat', '$poli', '$tanggal')";

    if(mysqli_query($koneksi, $query)){
        echo json_encode(array("message" => "Berhasil disimpan"));
    } else {
        echo json_encode(array("message" => "Gagal menyimpan"));
    }
} else {
    echo json_encode(array("message" => "Data tidak lengkap"));
}
?>