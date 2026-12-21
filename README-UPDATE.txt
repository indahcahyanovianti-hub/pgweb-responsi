SPAB MONITOR — BOLD GREEN EDITORIAL UPDATE

File yang perlu diganti pada folder proyek yang sudah ada:
1. index.php
2. map.php
3. assets/css/style.css
4. assets/js/map.js
5. includes/header.php

Perubahan:
- Beranda memakai komposisi editorial dengan foto dokumentasi kegiatan SPAB dari BPBD Kabupaten Sleman.
- Tipografi diperbesar dan diperberat pada navigasi, heading, teks isi, kontrol peta, legenda, pop-up, dan tabel.
- Nuansa hijau tetap dominan, dengan aksen lime dan latar warm-paper.
- Peta menampilkan panel LEGENDA SIMBOL PETA di sisi kanan.
- Setiap baris legenda memakai bentuk pin, warna, dan huruf yang sama dengan marker pada peta; kategori dan jumlahnya dibaca dari atribut ancaman pada MySQL.
- Klik item legenda memfilter titik pada peta.
- Legenda juga menjelaskan lingkaran bernomor sebagai kumpulan marker (marker cluster).
- Marker menampilkan tooltip nama sekolah dan kategori ancaman ketika diarahkan.
- Halaman data mempertahankan pagination; style tabel dan kontrol diperbesar.

Pemasangan:
1. Buat salinan cadangan lima file lama.
2. Ekstrak ZIP.
3. Salin isi folder pgweb-responsi ke folder proyek lokal, misalnya C:\xampp\htdocs\pgweb-responsi.
4. Pilih Replace saat Windows meminta konfirmasi.
5. Buka ulang halaman dan tekan Ctrl+F5.

Tidak perlu:
- Mengimpor ulang 102 rekaman.
- Mengganti database.sql atau config/database.php.
- Menghapus/menimpa folder screenshot.
- Mengubah README.md.

Foto dokumentasi diambil dari artikel resmi BPBD Kabupaten Sleman tentang pembentukan SPAB di SD Negeri Soprayan (21 Februari 2024):
https://bpbd.slemankab.go.id/pembentukan-satuan-pendidikan-aman-bencana-spab-di-sd-n-soprayan/
Foto dimuat dari situs resmi BPBD Sleman dan diberi kredit pada halaman aplikasi. Koneksi internet diperlukan agar foto dan Google Fonts termuat.

Catatan legenda:
Warna dan huruf marker menunjukkan kategori yang tercatat dalam kolom ancaman. Ini bukan klasifikasi tingkat bahaya atau risiko sekolah.
