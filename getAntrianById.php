<?php
header('Content-Type: application/json');
include 'koneksi.php';

// Ambil ID dari URL (contoh: getAntrianById.php?id=1)
$id = $_GET['id'];

$sql = "SELECT * FROM antrian WHERE id = '$id'";
$result = $koneksi->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // Format JSON harus sesuai dengan Model Data Kotlin
    $data = array(
        'id' => $row['id'],
        'namaPasien' => $row['nama_pasien'],
        'noRekamMedis' => $row['no_rekam_medis'],
        'poli' => $row['poli'],
        'alamat' => $row['alamat'],
        'dokter' => $row['dokter'], // Pastikan nama kolom database benar
        'tanggal' => $row['tanggal'],
        'status' => $row['status']
    );
    echo json_encode($data);
} else {
    echo json_encode(null);
}

$koneksi->close();
?>