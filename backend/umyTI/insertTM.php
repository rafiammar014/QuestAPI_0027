<?php
include_once "koneks.php";

$inputData = json_decode(file_get_contents('php://input'), true);

if ($inputData !== null) {
    $nama   = isset($inputData['nama'])   ? $inputData['nama']   : '';
    $alamat = isset($inputData['alamat']) ? $inputData['alamat'] : '';
    $telpon = isset($inputData['telpon']) ? $inputData['telpon'] : '';

    $query = mysqli_query($conn, "INSERT INTO teman (nama, alamat, telpon) VALUES ('".$nama."', '".$alamat."', '".$telpon."')");

    if ($query) {
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Data berhasil disimpan']);
    } else {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(['error' => 'Gagal menyimpan data']);
    }
} else {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'Invalid JSON data']);
}

mysqli_close($conn);
?>
