<?php
header('Content-Type: application/json');
include('koneksi.php');

$query = "SELECT * FROM antrian ORDER BY id DESC";
$result = mysqli_query($con, $query);

$response = array();
while ($row = mysqli_fetch_assoc($result)) {
    $response[] = $row;
}

echo json_encode($response);
mysqli_close($con);
?>