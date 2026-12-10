# 🛒 POS MINIMART
### Sistem Informasi Point of Sale dan Manajemen Persediaan Barang Berbasis Web

POS Minimart merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan operasional minimarket, mulai dari pengelolaan data barang, transaksi penjualan, transaksi pembelian, hingga pemantauan persediaan barang.

Aplikasi ini dibangun menggunakan PHP, MySQL, HTML, CSS, dan JavaScript dengan sistem pengelolaan database menggunakan PDO (PHP Data Objects).

POS Minimart dirancang untuk memberikan kemudahan bagi pemilik maupun karyawan minimarket dalam menjalankan aktivitas operasional secara lebih terstruktur, efektif, dan efisien.

---

## 📌 Daftar Isi

1. Tentang Project
2. Tujuan Pengembangan
3. Fitur Utama Aplikasi
4. Pengembangan dan Peningkatan Fitur
5. Hak Akses Pengguna
6. Teknologi yang Digunakan
7. Struktur Project
8. Persyaratan Sistem
9. Cara Instalasi
10. Cara Menjalankan Aplikasi
11. Pengujian Sistem
12. Pengembangan Selanjutnya

---

## 1. 📖 Tentang Project

POS Minimart adalah sistem Point of Sale (POS) yang digunakan untuk mendukung kegiatan operasional minimarket melalui satu aplikasi terintegrasi.

Sistem ini menyediakan beberapa modul utama yang saling berhubungan, seperti:

- Manajemen data barang.
- Manajemen transaksi penjualan.
- Manajemen transaksi pembelian.
- Pengelolaan persediaan barang.
- Pemantauan statistik melalui dashboard.
- Pengaturan hak akses pengguna.

Dengan adanya sistem ini, pengelolaan barang dan transaksi dapat dilakukan secara digital sehingga proses pencatatan menjadi lebih terorganisir dan mudah dipantau.

## 2. 🎯 Tujuan Pengembangan

Pengembangan aplikasi POS Minimart memiliki beberapa tujuan, yaitu:

1. Mempermudah proses pencatatan transaksi penjualan dan pembelian.
2. Membantu pengelolaan data barang agar lebih terstruktur.
3. Mempermudah pemantauan jumlah persediaan barang.
4. Mengurangi kesalahan dalam pencatatan data secara manual.
5. Menyediakan informasi penjualan dan pembelian melalui dashboard.
6. Membatasi akses pengguna berdasarkan tanggung jawab masing-masing.
7. Meningkatkan kenyamanan pengguna melalui tampilan antarmuka yang lebih modern.

## 3. ✨ Fitur Utama Aplikasi

### A. Authentication dan Login

Fitur autentikasi digunakan untuk memastikan bahwa hanya pengguna yang memiliki akun yang dapat mengakses aplikasi.

Fitur ini meliputi:
- Login menggunakan username dan password.
- Pengelolaan sesi pengguna.
- Pembatasan akses berdasarkan role.
- Logout untuk mengakhiri sesi pengguna.

### B. Dashboard

Dashboard merupakan halaman utama yang menampilkan informasi penting mengenai aktivitas minimarket.

Informasi yang ditampilkan meliputi:
- Total penjualan hari ini.
- Total transaksi hari ini.
- Total data barang.
- Informasi stok minimum.
- Total penjualan bulanan.
- Total pembelian bulanan.
- Aktivitas penjualan terbaru.
- Aktivitas pembelian terbaru.

### C. Manajemen Data Barang

Fitur ini digunakan untuk mengelola informasi barang yang tersedia di minimarket.

Pengelolaan data meliputi:
- Menambahkan barang baru.
- Melihat daftar barang.
- Mengubah informasi barang.
- Menghapus data barang.
- Mengelola kode dan nama barang.
- Mengelola kategori dan satuan barang.
- Mengatur harga beli dan harga jual.
- Mengatur jumlah stok barang.
- Mengatur batas stok minimum.
- Menyimpan informasi tanggal kedaluwarsa jika tersedia.

### D. Transaksi Penjualan

Fitur penjualan digunakan untuk mencatat transaksi pembelian pelanggan di minimarket.

Fitur ini membantu proses:
- Pencatatan transaksi penjualan.
- Pemilihan barang yang dijual.
- Penghitungan total transaksi.
- Penyimpanan data transaksi.
- Pemantauan riwayat penjualan.

### E. Transaksi Pembelian

Fitur pembelian digunakan untuk mencatat aktivitas pembelian atau penambahan persediaan barang dari pemasok.

Fitur ini meliputi:
- Pencatatan nomor faktur.
- Pencatatan data pembelian.
- Penyimpanan informasi barang yang dibeli.
- Pencatatan total harga pembelian.
- Pemantauan riwayat pembelian.

### F. Manajemen Persediaan

Fitur persediaan membantu pengguna memantau kondisi stok barang yang tersedia.

Informasi yang dikelola meliputi:
- Jumlah stok barang.
- Batas minimum persediaan.
- Kondisi stok barang.
- Informasi barang yang perlu segera dilakukan pengecekan.

## 4. 🚀 Pengembangan dan Peningkatan Fitur

Pada tahap pengembangan, dilakukan beberapa peningkatan terhadap tampilan dan fungsi aplikasi agar lebih nyaman digunakan.

### A. Modernisasi Desain Antarmuka

Tampilan aplikasi diperbarui menggunakan kombinasi warna ungu dan lavender untuk memberikan kesan modern, elegan, dan konsisten.

Peningkatan meliputi:
- Pembaruan warna utama aplikasi.
- Penyesuaian tampilan kartu dashboard.
- Penambahan efek hover.
- Penggunaan sudut elemen yang lebih halus.
- Penyesuaian jarak dan tata letak komponen.

### B. Fitur Pencarian Barang

Menambahkan kolom pencarian pada halaman data barang.

Pengguna dapat mencari barang berdasarkan:
- Kode barang.
- Nama barang.

Hasil pencarian akan ditampilkan secara langsung sesuai kata kunci yang dimasukkan tanpa harus memuat ulang halaman.

### C. Notifikasi Peringatan Stok Minimum

Menambahkan notifikasi pada dashboard untuk memberikan informasi ketika terdapat barang yang sudah mencapai batas stok minimum.

Fitur ini membantu Admin dan Gudang mengetahui barang yang perlu segera diperiksa atau ditambah persediaannya.

### D. Pembaruan Tampilan Dashboard

Kartu informasi pada dashboard diperbarui agar lebih menarik dan mudah dibaca.

Peningkatan meliputi:
- Tampilan kartu dengan gradasi warna lembut.
- Efek bayangan.
- Efek animasi saat kursor diarahkan ke kartu.
- Penyesuaian ukuran teks dan ikon.
- Penggunaan warna ungu sebagai identitas visual aplikasi.

### E. Informasi Tanggal dan Jam Real-Time

Menambahkan tampilan tanggal dan jam pada dashboard.

Informasi diperbarui secara otomatis setiap detik menggunakan JavaScript sehingga pengguna dapat melihat waktu secara langsung ketika menggunakan aplikasi.

### F. Fitur Dark Mode

Menambahkan pilihan mode gelap dan terang pada dashboard.

Fitur ini memungkinkan pengguna mengubah tampilan aplikasi sesuai kenyamanan masing-masing.

### G. Notifikasi Toast

Menambahkan notifikasi berbentuk toast pada proses pengelolaan data barang.

Notifikasi digunakan untuk memberikan informasi mengenai:
- Keberhasilan penambahan barang.
- Keberhasilan perubahan data barang.
- Keberhasilan penghapusan barang.
- Kegagalan proses pengelolaan data.

Notifikasi ditampilkan sementara dan menghilang secara otomatis sehingga tidak mengganggu aktivitas pengguna.

## 5. 👥 Hak Akses Pengguna

Aplikasi POS Minimart menggunakan sistem multi-role untuk membedakan hak akses berdasarkan tugas dan tanggung jawab pengguna.

| Role | Hak Akses |
|---|---|
| Admin | Mengelola dan memantau keseluruhan sistem sesuai hak akses yang tersedia. |
| Kasir | Mengakses fitur penjualan dan informasi yang berkaitan dengan transaksi. |
| Gudang | Mengelola data barang, persediaan, dan pembelian. |

Pembagian hak akses bertujuan agar setiap pengguna dapat menjalankan tugasnya sesuai tanggung jawab masing-masing.

## 6. 💻 Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Mengembangkan logika dan proses backend aplikasi. |
| MySQL | Menyimpan dan mengelola data aplikasi. |
| PDO | Menghubungkan PHP dengan database. |
| HTML | Membuat struktur halaman web. |
| CSS | Mengatur desain dan tampilan aplikasi. |
| JavaScript | Menambahkan interaksi pada halaman web. |
| Laragon | Menjalankan server lokal untuk pengembangan. |
| GitHub | Menyimpan source code dan dokumentasi project. |

## 7. 📂 Struktur Project

Struktur folder utama aplikasi disusun untuk memisahkan konfigurasi, halaman aplikasi, aset, dan proses pengelolaan data.

Contoh struktur direktori:

```text
pos_minimart/
│
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   └── images/
│
├── config/
│   └── config.php
│
├── dashboard.php
├── barang.php
├── penjualan.php
├── pembelian.php
│
├── index.php
├── login.php
├── logout.php
│
├── README.md
└── ...
```

Catatan: Struktur di atas merupakan gambaran umum. File dan folder lainnya mengikuti struktur project yang digunakan.

## 8. ⚙️ Persyaratan Sistem

Untuk menjalankan aplikasi, diperlukan:

- Sistem operasi Windows atau sistem operasi lain yang mendukung PHP.
- Laragon atau web server sejenis.
- PHP.
- MySQL.
- Browser seperti Google Chrome atau Microsoft Edge.
- Text editor seperti Visual Studio Code.

## 9. 🛠️ Cara Instalasi

Ikuti langkah berikut untuk menjalankan project di komputer lokal.

**Langkah 1 — Persiapan Project**

- Pastikan Laragon sudah terinstal.
- Salin folder project `pos_minimart` ke direktori:

```text
C:\laragon\www\
```

**Langkah 2 — Menjalankan Laragon**

- Buka aplikasi Laragon.
- Klik tombol Start All.
- Pastikan Apache dan MySQL berjalan.

**Langkah 3 — Membuat Database**

- Buka browser.
- Akses `http://localhost/phpmyadmin`.
- Buat database dengan nama:

```text
pos_minimart
```

- Import file database SQL yang disertakan dalam project jika tersedia.

**Langkah 4 — Konfigurasi Database**

Buka file konfigurasi database pada folder `config/config.php`.

Pastikan pengaturan koneksi sesuai dengan database lokal:

```php
DB_HOST = localhost
DB_NAME = pos_minimart
DB_USER = root
DB_PASS = 
```

Sesuaikan format penulisan dengan konfigurasi yang digunakan dalam file project.

**Langkah 5 — Menjalankan Aplikasi**

Buka browser dan akses:

```text
http://localhost/pos_minimart/
```

Aplikasi siap dijalankan apabila konfigurasi database dan server sudah benar.

## 10. 🧪 Pengujian Sistem

Pengujian dilakukan untuk memastikan fitur utama aplikasi dapat berjalan sesuai fungsinya.

Beberapa pengujian yang dapat dilakukan:

1. Menguji proses login dan logout.
2. Menguji hak akses Admin, Kasir, dan Gudang.
3. Menguji proses penambahan data barang.
4. Menguji proses perubahan data barang.
5. Menguji proses penghapusan data barang.
6. Menguji fitur pencarian barang.
7. Menguji proses transaksi penjualan.
8. Menguji proses transaksi pembelian.
9. Menguji tampilan peringatan stok minimum.
10. Menguji fitur Dark Mode.
11. Menguji notifikasi Toast.
12. Menguji tampilan dashboard dan informasi waktu.

## 11. 🔮 Pengembangan Selanjutnya

Aplikasi POS Minimart masih dapat dikembangkan lebih lanjut untuk meningkatkan fungsi dan kualitas sistem.

Rencana pengembangan berikutnya antara lain:

- Menambahkan grafik visual penjualan dan pembelian.
- Mengembangkan laporan penjualan berdasarkan periode tertentu.
- Menambahkan fitur ekspor laporan ke PDF atau Excel.
- Menambahkan fitur cetak struk transaksi.
- Mengembangkan pengelolaan data pemasok.
- Menambahkan notifikasi barang mendekati tanggal kedaluwarsa.
- Mengembangkan fitur pencadangan database.
- Meningkatkan keamanan dan validasi data.

## 12. 📌 Penutup

POS Minimart merupakan aplikasi pengelolaan minimarket berbasis web yang dikembangkan untuk membantu proses pencatatan transaksi dan pengelolaan persediaan barang.

Melalui pengembangan fitur dan pembaruan antarmuka, aplikasi diharapkan dapat memberikan pengalaman penggunaan yang lebih mudah, nyaman, dan efisien.

Project ini juga menjadi sarana pembelajaran dalam menerapkan konsep pemrograman web, pengelolaan database MySQL, autentikasi pengguna, pembagian hak akses, serta pengembangan antarmuka aplikasi.

---

**Nama Project:** POS Minimart  
**Kategori:** Sistem Informasi Berbasis Web  
**Backend:** PHP  
**Database:** MySQL  
**Development Environment:** Laragon  
**Repository:** GitHub
