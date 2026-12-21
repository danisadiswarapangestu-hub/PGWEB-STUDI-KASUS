<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Interaktif — HalteTJ DIY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Leaflet JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <!-- Plugin: MarkerCluster -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">
    <!-- Plugin: Leaflet-Search -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-search@3.0.9/dist/leaflet-search.min.css">
    <!-- Plugin: Leaflet.EasyButton -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-easybutton@2/src/easy-button.css">
    <link href="style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-tj sticky-top">
    <div class="container-fluid px-3">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-bus-front me-2"></i>HalteTJ DIY
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link active" href="peta.php">Peta Interaktif</a></li>
                <li class="nav-item"><a class="nav-link" href="tabel.php">Data Tabel</a></li>
            </ul>
        </div>
    </div>
</nav>

<div id="map"></div>

<!-- Panel Filter Cepat -->
<div class="map-toolbar">
    <label for="filterJenis" class="form-label fw-semibold small mb-1">
        <i class="bi bi-funnel-fill text-success me-1"></i>Filter Jenis Halte
    </label>
    <select id="filterJenis" class="form-select form-select-sm mb-2">
        <option value="semua">Semua Jenis</option>
        <option value="Permanen">Permanen (Shelter)</option>
        <option value="Portabel">Portabel / TPB</option>
    </select>
    <div id="infoCount" class="small text-muted">Memuat data...</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="https://unpkg.com/leaflet-search@3.0.9/dist/leaflet-search.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/leaflet-easybutton@2/src/easy-button.js"></script>

<script>
// ============================================================
// KONFIGURASI GEOSERVER (WMS)
// ============================================================
const GEOSERVER_WMS_URL = "http://localhost:8080/geoserver/wms";
const WMS_LAYER_ADMIN   = "transjogja:admin_diy";
const WMS_LAYER_JALAN   = "transjogja:jalan_diy";

const DEFAULT_CENTER = [-7.7956, 110.3695]; // Pusat Kota Yogyakarta
const DEFAULT_ZOOM   = 12;

// Inisialisasi Peta
const map = L.map('map', {
    center: DEFAULT_CENTER,
    zoom: DEFAULT_ZOOM
});

// Basemap (tanpa API key)
const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

const esriStreet = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
    maxZoom: 19,
    attribution: 'Tiles © Esri'
});

const esriSat = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    maxZoom: 18,
    attribution: 'Tiles © Esri'
});

// Layer WMS GeoServer
const wmsAdmin = L.tileLayer.wms(GEOSERVER_WMS_URL, {
    layers: WMS_LAYER_ADMIN,
    format: 'image/png',
    transparent: true,
    opacity: 0.45,
    attribution: 'GeoServer WMS - Batas Administrasi'
});

const wmsJalan = L.tileLayer.wms(GEOSERVER_WMS_URL, {
    layers: WMS_LAYER_JALAN,
    format: 'image/png',
    transparent: true,
    opacity: 0.75,
    attribution: 'GeoServer WMS - Jaringan Jalan'
});

// Cluster Marker untuk Halte (dari MySQL via get_halte.php)
const markerCluster = L.markerClusterGroup();
map.addLayer(markerCluster);

let searchControl = null;

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
}

function getMarkerIcon(jenis) {
    const color = jenis === 'Permanen' ? '#198754' : '#f59e0b';
    return L.divIcon({
        className: 'custom-halte-icon',
        html: `<div style="
            background:${color};
            width:14px;height:14px;
            border-radius:50%;
            border:2.5px solid #fff;
            box-shadow:0 1px 5px rgba(0,0,0,0.45);
        "></div>`,
        iconSize: [14, 14],
        iconAnchor: [7, 7],
        popupAnchor: [0, -8]
    });
}

// Ambil parameter URL jika dibuka dari tombol "Peta" di tabel.php
const urlParams = new URLSearchParams(window.location.search);
const targetId  = urlParams.get('id');
const targetLat = parseFloat(urlParams.get('lat'));
const targetLon = parseFloat(urlParams.get('lon'));

function loadHalteData(jenisFilter = 'semua') {
    const url = `get_halte.php?jenis=${encodeURIComponent(jenisFilter)}`;
    fetch(url)
        .then(res => res.json())
        .then(geojson => {
            markerCluster.clearLayers();

            let targetMarker = null;

            L.geoJSON(geojson, {
                pointToLayer: function (feature, latlng) {
                    return L.marker(latlng, {
                        icon: getMarkerIcon(feature.properties.jenis_halte),
                        title: feature.properties.nama_halte
                    });
                },
                onEachFeature: function (feature, m) {
                    const p = feature.properties;
                    const coords = feature.geometry.coordinates;
                    const badgeClass = p.jenis_halte === 'Permanen' ? 'bg-success' : 'bg-warning text-dark';

                    const popupHtml = `
                        <div style="min-width:220px;">
                            <h6 class="fw-bold mb-1">${escapeHtml(p.nama_halte)}</h6>
                            <span class="badge ${badgeClass} mb-2">${escapeHtml(p.jenis_halte)}</span>
                            <table class="table table-sm table-borderless small mb-2">
                                <tr><td class="text-muted p-0 pe-2">Jaringan</td><td class="p-0">${escapeHtml(p.koridor)}</td></tr>
                                <tr><td class="text-muted p-0 pe-2">Jam Ops</td><td class="p-0">${escapeHtml(p.jam_operasional)}</td></tr>
                                <tr><td class="text-muted p-0 pe-2">Koordinat</td><td class="p-0">${coords[1].toFixed(6)}, ${coords[0].toFixed(6)}</td></tr>
                                <tr><td class="text-muted p-0 pe-2">Info</td><td class="p-0">${escapeHtml(p.keterangan)}</td></tr>
                            </table>
                            <a href="https://www.google.com/maps?q=${coords[1]},${coords[0]}" target="_blank" class="btn btn-sm btn-outline-success w-100">
                                <i class="bi bi-compass me-1"></i>Buka di Google Maps
                            </a>
                        </div>
                    `;
                    m.bindPopup(popupHtml);
                    markerCluster.addLayer(m);

                    if (targetId && String(p.id) === String(targetId)) {
                        targetMarker = m;
                    }
                }
            });

            document.getElementById('infoCount').textContent = `Menampilkan ${geojson.features.length} halte`;

            // Pasang / refresh Leaflet-Search langsung pada markerCluster
            if (searchControl) {
                map.removeControl(searchControl);
            }
            searchControl = new L.Control.Search({
                layer: markerCluster,
                propertyName: 'title',
                position: 'topright',
                initial: false,
                zoom: 17,
                marker: false,
                textPlaceholder: 'Cari nama halte...'
            });
            searchControl.on('search:locationfound', function (e) {
                if (e.layer) {
                    markerCluster.zoomToShowLayer(e.layer, function () {
                        e.layer.openPopup();
                    });
                }
            });
            map.addControl(searchControl);

            // Jika diarahkan dari tabel.php
            if (targetMarker && !isNaN(targetLat) && !isNaN(targetLon)) {
                map.setView([targetLat, targetLon], 17);
                setTimeout(() => {
                    markerCluster.zoomToShowLayer(targetMarker, () => {
                        targetMarker.openPopup();
                    });
                }, 400);
            }
        })
        .catch(err => {
            console.error(err);
            document.getElementById('infoCount').textContent = 'Gagal memuat data dari database.';
        });
}

// Kontrol Layer
const baseMaps = {
    "OpenStreetMap": osm,
    "Esri Street Map": esriStreet,
    "Esri Satellite": esriSat
};

const overlayMaps = {
    "Halte Trans Jogja (MySQL)": markerCluster,
    "Batas Administrasi (WMS)": wmsAdmin,
    "Jaringan Jalan (WMS)": wmsJalan
};

L.control.layers(baseMaps, overlayMaps, { collapsed: true }).addTo(map);
L.control.scale({ imperial: false }).addTo(map);

// Plugin: EasyButton (Reset View)
L.easyButton('<i class="bi bi-house-door-fill"></i>', function () {
    map.setView(DEFAULT_CENTER, DEFAULT_ZOOM);
}, 'Reset Tampilan Peta').addTo(map);

// Legenda
const legend = L.control({ position: 'bottomright' });
legend.onAdd = function () {
    const div = L.DomUtil.create('div', 'legend-box');
    div.innerHTML = `
        <div class="fw-bold mb-1">Legenda</div>
        <div><span class="legend-dot" style="background:#198754;"></span>Halte Permanen</div>
        <div><span class="legend-dot" style="background:#f59e0b;"></span>Halte Portabel / TPB</div>
    `;
    return div;
};
legend.addTo(map);

// Filter dropdown
document.getElementById('filterJenis').addEventListener('change', function () {
    loadHalteData(this.value);
});

// Muat awal
loadHalteData('semua');
</script>
</body>
</html>