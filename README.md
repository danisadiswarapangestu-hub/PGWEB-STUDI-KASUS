# SIPETA TJ — WebGIS Persebaran Halte Trans Jogja

## Deskripsi Produk
**SIPETA TJ** adalah aplikasi WebGIS tematik transportasi yang menyajikan persebaran halte Trans Jogja di Daerah Istimewa Yogyakarta secara interaktif. Aplikasi ini terdiri dari tiga halaman utama:
1. **Landing Page (`index.php`)**: ringkasan produk, latar belakang, serta statistik jumlah halte langsung dari database MySQL.
2. **Peta Interaktif (`peta.php`)**: peta web Leaflet JS yang menampilkan titik halte dari MySQL, layer batas administrasi dan jaringan jalan dari GeoServer (WMS), filter jenis halte, serta pencarian nama halte.
3. **Data Tabel (`tabel.php`)**: daftar seluruh halte dari database MySQL lengkap dengan pencarian, filter jenis/jaringan, dan tautan langsung untuk menuju lokasi halte di peta.

## Teknologi Pembangun
- **HTML5 & CSS3**
- **Bootstrap 5** & **Bootstrap Icons**
- **PHP & MySQL** (database `webgis_transjogja`, tabel `halte_transjogja`)
- **Leaflet JS**
- **Plugin Leaflet JS**:
  - `Leaflet.markercluster` (pengelompokan titik halte)
  - `Leaflet-Search` (pencarian nama halte di peta)
  - `Leaflet.EasyButton` (tombol reset tampilan peta)
- **GeoServer (WMS)** (layer batas administrasi dan jaringan jalan)

## Sumber Data
- **Data Titik Halte**: OpenStreetMap melalui [Overpass Turbo](https://overpass-turbo.eu/) (269 titik halte di wilayah DIY).
- **Data Layer WMS**: Peta Rupa Bumi Indonesia (RBI) / Ina-Geoportal (batas administrasi & jaringan jalan) yang dipublikasikan melalui GeoServer lokal.

## Cara Menjalankan di Lokal (XAMPP / Laragon)
1. Salin seluruh folder ini ke `htdocs/transjogja` (XAMPP) atau `www/transjogja` (Laragon).
2. Jalankan **Apache**, **MySQL**, dan **GeoServer**.
3. Buat database `webgis_transjogja` dan tabel `halte_transjogja`, lalu impor `insert_halte.sql` melalui phpMyAdmin.
4. Sesuaikan variabel `GEOSERVER_WMS_URL`, `WMS_LAYER_ADMIN`, dan `WMS_LAYER_JALAN` di bagian atas `<script>` pada `peta.php` dengan nama workspace dan layer GeoServer milikmu.
5. Buka `http://localhost/transjogja/` di browser.

## Tangkapan Layar Komponen Penting
Ganti path gambar di bawah ini dengan screenshot dari aplikasimu sebelum dikumpulkan:

### 1. Landing Page
![Landing Page](screenshots/landing_page.png)

### 2. Peta Interaktif / WebGIS
![Peta Interaktif](screenshots/peta_interaktif.png)

### 3. Tabel Data dari Database MySQL
![Tabel Data](screenshots/tabel_data.png)
