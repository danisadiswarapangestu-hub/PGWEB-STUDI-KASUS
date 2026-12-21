<?php
header("Content-Type: application/json; charset=utf-8");
require_once "koneksi.php";

$jenis = isset($_GET['jenis']) ? trim($_GET['jenis']) : '';
$koridor = isset($_GET['koridor']) ? trim($_GET['koridor']) : '';

$sql = "SELECT id, nama_halte, koridor, jenis_halte, kecamatan, jam_operasional, latitude, longitude, keterangan FROM halte_transjogja WHERE 1=1";
$params = [];
$types = "";

if ($jenis !== '' && $jenis !== 'semua') {
    $sql .= " AND jenis_halte = ?";
    $params[] = $jenis;
    $types .= "s";
}

if ($koridor !== '' && $koridor !== 'semua') {
    $sql .= " AND koridor = ?";
    $params[] = $koridor;
    $types .= "s";
}

$sql .= " ORDER BY nama_halte ASC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$features = [];
while ($row = mysqli_fetch_assoc($result)) {
    $features[] = [
        "type" => "Feature",
        "geometry" => [
            "type" => "Point",
            "coordinates" => [(float)$row['longitude'], (float)$row['latitude']]
        ],
        "properties" => [
            "id" => (int)$row['id'],
            "nama_halte" => $row['nama_halte'],
            "koridor" => $row['koridor'],
            "jenis_halte" => $row['jenis_halte'],
            "kecamatan" => $row['kecamatan'],
            "jam_operasional" => $row['jam_operasional'],
            "keterangan" => $row['keterangan'] ?? "-"
        ]
    ];
}

echo json_encode([
    "type" => "FeatureCollection",
    "features" => $features
], JSON_UNESCAPED_UNICODE);

mysqli_close($conn);
?>
