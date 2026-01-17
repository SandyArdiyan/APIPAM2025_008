<?php
// Matikan error HTML yang bikin rusak JSON
error_reporting(0);
header('Content-Type: application/json');
include('koneksi.php');

// Tangkap ID
$id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($id)) {
    // Jangan biarkan kosong, kirim JSON error
    echo json_encode(["error" => "ID tidak ditemukan di URL"]);
    exit();
}

$query = "SELECT * FROM antrian WHERE id = '$id'";
$result = mysqli_query($con, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    // Paksa ID jadi String agar Android senang
    $row['id'] = (string)$row['id'];
    echo json_encode($row);
} else {
    // Jika data tidak ada di database
    echo json_encode(["error" => "Data tidak ditemukan"]);
}

mysqli_close($con);
?>