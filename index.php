<?php
require_once "koneksi.php";

$total = 0;
$permanen = 0;
$portabel = 0;
$jaringan = 0;

$q1 = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM halte_transjogja");
if ($r = mysqli_fetch_assoc($q1)) $total = (int)$r['jml'];

$q2 = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM halte_transjogja WHERE jenis_halte = 'Permanen'");
if ($r = mysqli_fetch_assoc($q2)) $permanen = (int)$r['jml'];

$q3 = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM halte_transjogja WHERE jenis_halte = 'Portabel'");
if ($r = mysqli_fetch_assoc($q3)) $portabel = (int)$r['jml'];

$q4 = mysqli_query($conn, "SELECT COUNT(DISTINCT koridor) AS jml FROM halte_transjogja");
if ($r = mysqli_fetch_assoc($q4)) $jaringan = (int)$r['jml'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persebaran Halte Trans Jogja — WebGIS DIY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-tj sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-bus-front me-2"></i>HalteTJ DIY
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item"><a class="nav-link active" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="peta.php">Peta Interaktif</a></li>
                <li class="nav-item"><a class="nav-link" href="tabel.php">Data Tabel</a></li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="small text-warning fw-semibold text-uppercase mb-2">
                    WebGIS Transportasi · Daerah Istimewa Yogyakarta
                </div>
                <h1 class="display-5 fw-bold mb-3">Persebaran Halte Trans Jogja</h1>
                <p class="mb-4 text-white-50 mx-auto" style="max-width: 600px;">
                    Peta interaktif untuk menelusuri lokasi titik pemberhentian bus, jenis shelter
                    (permanen atau portabel), serta kelengkapan fasilitas di Kota Yogyakarta, Sleman, dan Bantul.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="peta.php" class="btn btn-tj px-4 py-2">Buka Peta</a>
                    <a href="tabel.php" class="btn btn-outline-light px-4 py-2">Lihat Data Tabel</a>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="py-4">
    <div class="container">
        <div class="stat-strip mb-4">
            <div class="row g-0 text-center">
                <div class="col-6 col-md-3 stat-item border-end">
                    <div class="stat-number"><?= $total ?></div>
                    <div class="small text-muted">Total Titik Halte</div>
                </div>
                <div class="col-6 col-md-3 stat-item border-end">
                    <div class="stat-number"><?= $permanen ?></div>
                    <div class="small text-muted">Halte Permanen</div>
                </div>
                <div class="col-6 col-md-3 stat-item border-end">
                    <div class="stat-number"><?= $portabel ?></div>
                    <div class="small text-muted">Halte Portabel / TPB</div>
                </div>
                <div class="col-6 col-md-3 stat-item">
                    <div class="stat-number"><?= $jaringan ?></div>
                    <div class="small text-muted">Jaringan Layanan</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="info-panel h-100">
                    <h5 class="fw-bold mb-2">Tentang Peta Ini</h5>
                    <p class="text-muted small mb-0">
                        Halaman ini disusun untuk memudahkan akses informasi lokasi halte Trans Jogja
                        di wilayah perkotaan Yogyakarta dan sekitarnya. Pengguna dapat mencari nama halte,
                        memfilter jenis shelter, serta mengecek informasi aksesibilitas langsung dari peta
                        maupun tabel data.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-panel h-100">
                    <h5 class="fw-bold mb-2">Komponen & Sumber Data</h5>
                    <p class="text-muted small mb-1"><strong>Teknologi:</strong> HTML, CSS, Bootstrap 5, PHP, MySQL, Leaflet JS (MarkerCluster, Search, EasyButton), dan GeoServer (WMS).</p>
                    <p class="text-muted small mb-0"><strong>Data:</strong> Titik halte dari OpenStreetMap (Overpass Turbo); batas administrasi & jaringan jalan dari RBI Skala 1:25.000 (Ina-Geoportal).</p>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="border-top bg-white py-3 mt-4">
    <div class="container text-center small text-muted">
        Responsi Praktikum Pemrograman Geospasial: Web · Sarjana Terapan SIG, Sekolah Vokasi UGM (2026)
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>