<?php
require_once "koneksi.php";

$q       = isset($_GET['q']) ? trim($_GET['q']) : '';
$jenis   = isset($_GET['jenis']) ? trim($_GET['jenis']) : '';
$koridor = isset($_GET['koridor']) ? trim($_GET['koridor']) : '';

// Daftar koridor/jaringan untuk dropdown filter
$koridorList = [];
$qk = mysqli_query($conn, "SELECT DISTINCT koridor FROM halte_transjogja ORDER BY koridor ASC");
while ($rk = mysqli_fetch_assoc($qk)) {
    $koridorList[] = $rk['koridor'];
}

$sql = "SELECT * FROM halte_transjogja WHERE 1=1";
$params = [];
$types = "";

if ($q !== '') {
    $sql .= " AND (nama_halte LIKE ? OR keterangan LIKE ?)";
    $like = "%" . $q . "%";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}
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

$rows = [];
while ($r = mysqli_fetch_assoc($result)) {
    $rows[] = $r;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tabel Halte — HalteTJ DIY</title>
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
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="peta.php">Peta Interaktif</a></li>
                <li class="nav-item"><a class="nav-link active" href="tabel.php">Data Tabel</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h3 class="fw-bold mb-0"><i class="bi bi-database text-success me-2"></i>Data Halte dari Database MySQL</h3>
            <small class="text-muted">Menampilkan <strong><?= count($rows) ?></strong> data halte Trans Jogja</small>
        </div>
        <a href="peta.php" class="btn btn-success btn-sm" style="background-color:#14532d; border-color:#14532d;">
            <i class="bi bi-map me-1"></i>Buka Peta Interaktif
        </a>
    </div>

    <div class="card table-card p-3 mb-4">
        <form method="GET" action="tabel.php" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Cari Nama / Fasilitas</label>
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Contoh: Malioboro, UGM, kursi roda..." value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Jenis Halte</label>
                <select name="jenis" class="form-select form-select-sm">
                    <option value="semua">Semua Jenis</option>
                    <option value="Permanen" <?= $jenis === 'Permanen' ? 'selected' : '' ?>>Permanen (Shelter)</option>
                    <option value="Portabel" <?= $jenis === 'Portabel' ? 'selected' : '' ?>>Portabel / TPB</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Jaringan</label>
                <select name="koridor" class="form-select form-select-sm">
                    <option value="semua">Semua</option>
                    <?php foreach ($koridorList as $k): ?>
                        <option value="<?= htmlspecialchars($k, ENT_QUOTES, 'UTF-8') ?>" <?= $koridor === $k ? 'selected' : '' ?>>
                            <?= htmlspecialchars($k, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-success btn-sm w-100" style="background-color:#14532d; border-color:#14532d;"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="tabel.php" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="card table-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0 small">
                <thead style="background-color:#14532d; color:#ffffff;">
                    <tr>
                        <th class="text-center" style="width:50px; background-color:#14532d; color:#ffffff;">No</th>
                        <th style="background-color:#14532d; color:#ffffff;">Nama Halte</th>
                        <th style="background-color:#14532d; color:#ffffff;">Jaringan</th>
                        <th style="background-color:#14532d; color:#ffffff;">Jenis</th>
                        <th style="background-color:#14532d; color:#ffffff;">Jam Operasional</th>
                        <th style="background-color:#14532d; color:#ffffff;">Koordinat (Lat, Lon)</th>
                        <th style="background-color:#14532d; color:#ffffff;">Keterangan / Fasilitas</th>
                        <th class="text-center" style="width:100px; background-color:#14532d; color:#ffffff;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Tidak ada data yang cocok dengan filter.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rows as $i => $row): ?>
                        <tr>
                            <td class="text-center"><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['nama_halte'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['koridor'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if ($row['jenis_halte'] === 'Permanen'): ?>
                                    <span class="badge bg-success">Permanen</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Portabel</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['jam_operasional'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="font-monospace"><?= htmlspecialchars($row['latitude'], ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars($row['longitude'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row['keterangan'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-center">
                                <a href="peta.php?id=<?= (int)$row['id'] ?>&lat=<?= urlencode($row['latitude']) ?>&lon=<?= urlencode($row['longitude']) ?>" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-geo-alt-fill"></i> Peta
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>