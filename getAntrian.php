<?php
header("Content-Type: application/json");
include 'koneksi.php';

$query = "SELECT * FROM antrian ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);

$json = array();
while($row = mysqli_fetch_assoc($result)){
    $json[] = array(
        // Kiri: Nama di Android (CamelCase) | Kanan: Nama di Database (SnakeCase)
        'id' => $row['id'],
        'namaPasien' => $row['nama_pasien'], 
        'noRekamMedis' => $row['no_rekam_medis'],
        'alamat' => $row['alamat'],
        'poli' => $row['poli'],
        'tanggal' => $row['tanggal']
    );
}

echo json_encode($json);
mysqli_close($koneksi);
?>