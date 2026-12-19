# SPAB MONITOR

**WebGIS Persebaran Satuan Pendidikan Aman Bencana Kabupaten Sleman**

SPAB MONITOR merupakan WebGIS tematik untuk mengeksplorasi persebaran Satuan Pendidikan Aman Bencana (SPAB) di Kabupaten Sleman. Aplikasi menyajikan peta interaktif, ringkasan jumlah rekaman per kapanewon, dan tabel sekolah yang terhubung dengan basis data MySQL.

## Preview Aplikasi

### Landing Page
![Landing Page](assets/screenshots/landing-page.png)

### Peta Interaktif
![Peta Interaktif](assets/screenshots/peta-interaktif.png)

### Filter Peta
![Filter Peta](assets/screenshots/filter-peta.png)

### Data Sekolah
![Data Sekolah](assets/screenshots/data-sekolah.png)

## Fitur

- Landing page dengan ringkasan jumlah rekaman, jumlah kapanewon, variasi tahun, dan grafik jumlah rekaman SPAB per kapanewon.
- Peta interaktif menggunakan LeafletJS dan basemap OpenStreetMap.
- Titik lokasi sekolah diambil dari MySQL, dilengkapi *marker clustering* dan *pop-up* informasi.
- Filter peta berdasarkan nama sekolah, kapanewon, dan jenjang yang tersedia.
- Layer pembanding dari layanan GeoServer WMS resmi.
- Tabel data dengan pencarian nama sekolah, kapanewon, atau kalurahan.

## Teknologi

HTML, CSS, Bootstrap 5, JavaScript, LeafletJS 1.9.4, Leaflet.markercluster 1.5.3, PHP, MySQL, dan GeoServer WMS.

## Sumber Data

Dataset utama: **Sebaran Satuan Pendidikan Aman Bencana Kabupaten Sleman**.

- Pemilik data: BPBD Kabupaten Sleman.
- Portal: Portal Satu Data Bencana Indonesia.
- Periode data pada deskripsi dataset: 2014–2024.
- Metadata portal tercatat dimodifikasi pada 8 Januari 2026. Tanggal pembaruan metadata tersebut tidak berarti periode data lokasi telah mencakup tahun 2026.
- Atribut yang digunakan mencakup nama objek, kapanewon, kalurahan, dusun, bentuk/jenjang pendidikan, status, tahun, sumber dana, sumber data, dan ancaman.
- Layanan GeoServer: `geonode:spab_sleman_2024`.
- Sistem koordinat pada respons WFS yang diperiksa: EPSG:9489 (SRGI2013 / UTM zona 49S). Proses impor mengubah koordinat ke longitude/latitude agar dapat ditampilkan pada Leaflet.

Tautan dataset: <https://data.bnpb.go.id/dataset/sebaran-satuan-pendidikan-aman-bencana1>

Endpoint WMS: <https://geoportal.slemankab.go.id/geoserver/wms>

Pada pengujian lokal, sebanyak **102 rekaman** berhasil diimpor ke MySQL. Jumlah tersebut merupakan isi dataset yang diuji, bukan jumlah seluruh satuan pendidikan di Kabupaten Sleman.

**Catatan lisensi data:** metadata portal belum mencantumkan lisensi penggunaan ulang secara jelas. Repository ini tidak menyertakan salinan data mentah. Periksa ketentuan dari penyedia data sebelum mendistribusikan ulang data hasil unduhan.

## Menjalankan Aplikasi dengan XAMPP

1. Salin folder proyek ke `C:\xampp\htdocs\pgweb-responsi`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka phpMyAdmin, lalu impor file `database.sql`.
4. Periksa konfigurasi koneksi pada `config/database.php`. Pengaturan bawaan menggunakan host `127.0.0.1`, user `root`, dan password kosong seperti instalasi XAMPP standar. Sesuaikan jika konfigurasi lokal berbeda.
5. Pastikan PHP dapat mengakses layanan WFS melalui internet dan ekstensi cURL aktif (atau `allow_url_fopen` tersedia).
6. Jalankan `http://localhost/pgweb-responsi/import_spab.php` satu kali untuk mengisi tabel MySQL dari WFS sumber.
7. Setelah proses impor selesai, nonaktifkan atau hapus `import_spab.php` pada komputer lokal.
8. Buka `http://localhost/pgweb-responsi/` untuk menggunakan aplikasi.

Importer membatasi akses HTTP hanya dari komputer lokal (`127.0.0.1` atau `::1`). Jangan menghapus pembatasan tersebut jika file importer masih disimpan.

## Struktur Folder

```text
pgweb-responsi/
├── api/
│   └── schools.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── map.js
│   └── screenshots/
│       ├── landing-page.png
│       ├── filter-peta.png
│       └── peta-interaktif.png
├── config/
│   └── database.php
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── data.php
├── database.sql
├── import_spab.php
├── index.php
├── map.php
└── README.md
```

## Pengembang

**Indah Cahya Novianti**  
NIM: 25/565798/SV/26994  
Program Studi Sarjana Terapan Sistem Informasi Geografis  
Universitas Gadjah Mada
