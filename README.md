# SPAB MONITOR

**WebGIS Persebaran Satuan Pendidikan Aman Bencana Kabupaten Sleman**

SPAB MONITOR adalah WebGIS tematik untuk menelusuri lokasi dan karakteristik Satuan Pendidikan Aman Bencana (SPAB) di Kabupaten Sleman. Aplikasi menghubungkan peta interaktif, informasi atribut sekolah, ringkasan data, dan tabel berbasis MySQL.

## Preview Aplikasi

### Beranda
![Landing Page](assets/screenshots/landing-page.png)

### Filter Peta
![Filter Peta](assets/screenshots/filter-peta.png)

### Peta Interaktif
![Peta Interaktif](assets/screenshots/peta-interaktif.png)

### Data Sekolah
![Data Sekolah](assets/screenshots/data-sekolah.png)

## Fitur

- **Beranda informatif:** menampilkan ringkasan jumlah rekaman, jumlah kapanewon, variasi tahun pembentukan, serta ringkasan rekaman menurut kapanewon dan kategori ancaman.
- **Peta interaktif:** menampilkan lokasi sekolah SPAB dari MySQL menggunakan LeafletJS dan *marker clustering*.
- **Legenda simbol tematik:** bentuk pin, warna, dan huruf marker mengikuti kategori pada atribut `ancaman`. Legenda menampilkan jumlah rekaman per kategori dan dapat diklik untuk menyaring lokasi pada peta.
- **Pop-up dan tooltip:** menampilkan nama sekolah serta informasi atribut ketika marker dipilih atau diarahkan.
- **Pencarian dan filter peta:** berdasarkan nama sekolah, kapanewon, jenjang pendidikan, dan kategori ancaman.
- **Pilihan peta dasar:** OpenStreetMap, Topografi Esri, dan Citra Satelit Esri.
- **Layer GeoServer WMS:** menyediakan layer pembanding sebaran SPAB resmi dan batas administrasi Sleman.
- **Kontrol peta:** *zoom*, skala, fokus ke hasil filter, tampilkan semua lokasi, serta koordinat kursor.
- **Tabel data sekolah:** mengambil data dari MySQL, dilengkapi pencarian dan *pagination* dengan pilihan 10, 15, atau 25 baris per halaman.

> Warna dan huruf marker hanya membedakan kategori ancaman yang tercatat pada atribut sumber. Simbol tersebut bukan klasifikasi tingkat bahaya atau tingkat risiko sekolah.

## Teknologi

- HTML, CSS, dan Bootstrap 5.3.8
- JavaScript
- LeafletJS 1.9.4
- Leaflet.markercluster 1.5.3
- PHP
- MySQL
- GeoServer Web Map Service (WMS)
- QGIS untuk pemeriksaan dan pengelolaan data spasial
- Git dan GitHub untuk pengelolaan repository

## Sumber Data

Dataset utama: **Sebaran Satuan Pendidikan Aman Bencana Kabupaten Sleman**.

- Pemilik data: BPBD Kabupaten Sleman.
- Portal: Portal Satu Data Bencana Indonesia.
- Periode data pada deskripsi dataset: 2014–2024.
- Metadata portal tercatat dimodifikasi pada 8 Januari 2026. Tanggal pembaruan metadata tidak berarti periode data lokasi telah mencakup tahun 2026.
- Atribut yang digunakan meliputi nama objek, kapanewon, kalurahan, dusun, bentuk/jenjang pendidikan, status, tahun, sumber dana, sumber data, dan ancaman.
- Layanan GeoServer: `geonode:spab_sleman_2024`.
- Sistem koordinat pada respons WFS yang diperiksa: EPSG:9489 (SRGI2013 / UTM zona 49S). Proses impor mengubah koordinat ke longitude/latitude agar dapat ditampilkan pada Leaflet.

Tautan dataset: <https://data.bnpb.go.id/dataset/sebaran-satuan-pendidikan-aman-bencana1>

Endpoint GeoServer WMS: <https://geoportal.slemankab.go.id/geoserver/wms>

Pada pengujian lokal, **102 rekaman** berhasil diimpor ke MySQL dan ditampilkan pada peta. Jumlah tersebut merupakan jumlah rekaman pada dataset yang diuji, bukan jumlah seluruh satuan pendidikan di Kabupaten Sleman.

**Catatan lisensi data:** metadata portal belum mencantumkan lisensi penggunaan ulang secara jelas. Repository ini tidak menyertakan salinan data mentah. Periksa ketentuan dari penyedia data sebelum mendistribusikan ulang data hasil unduhan.

## Menjalankan Aplikasi dengan XAMPP

1. Salin folder proyek ke `C:\xampp\htdocs\pgweb-responsi`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka phpMyAdmin, kemudian impor file `database.sql`.
4. Periksa konfigurasi koneksi pada `config/database.php`. Pengaturan bawaan menggunakan host `127.0.0.1`, user `root`, dan password kosong seperti instalasi XAMPP standar. Sesuaikan jika konfigurasi lokal berbeda.
5. Pastikan PHP dapat mengakses layanan WFS melalui internet dan ekstensi cURL aktif (atau `allow_url_fopen` tersedia).
6. Jalankan `http://localhost/pgweb-responsi/import_spab.php` satu kali untuk mengisi tabel MySQL dari WFS sumber.
7. Setelah proses impor selesai, nonaktifkan atau hapus `import_spab.php` pada komputer lokal.
8. Buka `http://localhost/pgweb-responsi/` untuk menggunakan aplikasi.

Importer membatasi akses HTTP hanya dari komputer lokal (`127.0.0.1` atau `::1`). Jangan menghapus pembatasan tersebut jika file importer masih disimpan.

## Pengembang

**Indah Cahya Novianti**  
NIM: 25/565798/SV/26994  
Program Studi Sarjana Terapan Sistem Informasi Geografis  
Universitas Gadjah Mada
