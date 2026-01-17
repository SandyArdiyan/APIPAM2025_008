<?php
// Wajib ada baris ini biar JSON tidak rusak kena warning
error_reporting(0);
header('Content-Type: application/json');

include('koneksi.php');

// Pastikan query benar
$query = "SELECT * FROM antrian ORDER BY id DESC";
$result = mysqli_query($con, $query);

$response = array();

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Konversi ID jadi String biar Android ga bingung
        $row['id'] = (string)$row['id'];
        $response[] = $row;
    }
}

// Cetak hasil JSON bersih
echo json_encode($response);

mysqli_close($con);
?>