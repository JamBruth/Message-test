<?php

header("Content-Type: application/json");

// Ambil data JSON dari JavaScript
$input = file_get_contents("php://input");

$data = json_decode($input, true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "Data tidak valid"
    ]);

    exit;
}

// Ambil data
$latitude = $data["latitude"] ?? null;
$longitude = $data["longitude"] ?? null;
$accuracy = $data["accuracy"] ?? null;

if ($latitude === null || $longitude === null) {

    echo json_encode([
        "success" => false,
        "message" => "Koordinat tidak ditemukan"
    ]);

    exit;
}

// Data yang akan disimpan
$newData = [
    "latitude" => $latitude,
    "longitude" => $longitude,
    "accuracy" => $accuracy,
    "time" => date("Y-m-d H:i:s")
];

// Baca data.json
$file = "data.json";

if (file_exists($file)) {

    $oldData = json_decode(
        file_get_contents($file),
        true
    );

} else {

    $oldData = [];

}

// Tambahkan data baru
$oldData[] = $newData;

// Simpan kembali ke JSON
file_put_contents(
    $file,
    json_encode($oldData, JSON_PRETTY_PRINT)
);

echo json_encode([
    "success" => true
]);

?>