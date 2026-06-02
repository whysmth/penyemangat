
# 🌟 Quote App – Kutipan Penyemangat + Dashboard Admin

Aplikasi web untuk menampilkan kutipan penyemangat acak dalam bahasa Indonesia, dilengkapi dengan animasi transisi, tombol "Kurang Semangat", serta dashboard admin untuk mengelola (tambah, edit, hapus) kutipan.

## ✨ Fitur

- **Halaman publik**  
  - Menampilkan kutipan penyemangat acak (database minimal 1000+ kutipan unik)  
  - Tombol **Kurang Semangat** → menampilkan kutipan baru dengan animasi *fade in/out*  
  - Responsif, bekerja di desktop dan ponsel  

- **Dashboard Admin** (Login diperlukan)  
  - Tambah kutipan baru (teks + penulis)  
  - Edit kutipan yang sudah ada  
  - Hapus kutipan  
  - Pagination untuk kemudahan browsing banyak data  

- **Keamanan dasar**  
  - Login dengan username dan password (hash password menggunakan `password_hash()`)  
  - Proteksi halaman admin dengan session  

- **Database**  
  - MySQL / MariaDB  
  - Otomatis terisi 1100+ kutipan saat instalasi  

## 🛠️ Teknologi yang Digunakan

| Komponen       | Teknologi                     |
|----------------|-------------------------------|
| Backend        | PHP (native, tanpa framework) |
| Database       | MySQL / MariaDB               |
| Frontend       | HTML5, CSS3, JavaScript (fetch API) |
| Animasi        | CSS transition + JavaScript   |
| Server lokal   | Laragon / XAMPP / MAMP        |

## 📁 Struktur Folder

quote_app/
├── index.php # Halaman utama publik
├── get_quote.php # API endpoint untuk ambil quote random (AJAX)
├── install.php # INSTALLASI (jalankan 1x) – buat DB, tabel, seed data
├── config/
│ └── db.php # Koneksi database (dibuat otomatis oleh install.php)
├── admin/
│ ├── login.php # Form login admin
│ ├── dashboard.php # CRUD kutipan
│ └── logout.php # Hapus session admin
└── README.md # File ini

## 🚀 Cara Install & Menjalankan

### Prasyarat
- Web server dengan PHP (≥7.4) dan MySQL (≥5.7)
- Direkomendasikan: **Laragon**, **XAMPP**, atau **MAMP**

### Langkah-langkah

1. **Clone atau download** semua file ke dalam folder web server, misal:  
   `C:\laragon\www\quote_app\`

2. **Jalankan web server** (Apache & MySQL) melalui Laragon / XAMPP.

3. **Buka browser** dan akses:  
   `http://localhost/quote_app/install.php`

4. **Installasi otomatis** akan:
   - Membuat database `quote_db`
   - Membuat tabel `quotes` dan `users`
   - Menambahkan user admin (username: `admin`, password: `admin123`)
   - Mengisi **1100+ kutipan** (tanpa angka di belakang)
   - Membuat file `config/db.php`

   Tunggu hingga muncul pesan **✅ Sukses**.

5. **Hapus atau pindahkan** file `install.php` (opsional, untuk keamanan).

6. **Buka halaman utama**:  
   `http://localhost/quote_app/index.php`

7. **Login ke dashboard admin**:  
   `http://localhost/quote_app/admin/login.php`  
   - Username: `admin`  
   - Password: `admin123`

## 🖥️ Penggunaan Dashboard Admin

Setelah login, Anda akan melihat daftar semua kutipan. Anda dapat:

| Aksi                     | Cara                                                                 |
|--------------------------|----------------------------------------------------------------------|
| **Tambah kutipan baru**  | Isi form "Tambah Kutipan Baru" → klik **Simpan**                     |
| **Edit kutipan**         | Klik tombol **Edit** pada baris kutipan → ubah teks/penulis → Update |
| **Hapus kutipan**        | Klik tombol **Hapus** → konfirmasi → kutipan terhapus                |
| **Logout**               | Klik tombol **Logout** di pojok kanan atas dashboard                 |

## 🧪 Demo Kredensial Default

| Role   | Username | Password  |
|--------|----------|-----------|
| Admin  | admin    | admin123  |

> **Catatan:** Ganti password setelah login pertama melalui phpMyAdmin atau dengan menambahkan fitur ganti password.

## ❗ Troubleshooting

### Error `Undefined variable $conn` atau `Call to member function query() on null`
- Penyebab: `install.php` dijalankan sebelum `config/db.php` terbentuk.
- Solusi: Gunakan file `install.php` terbaru (yang membuat koneksi sendiri & generate `config/db.php`). Jika sudah terlanjut error, hapus folder `config` lalu jalankan ulang `install.php`.

### Angka `(1)` , `(2)` muncul di belakang kutipan
- Gunakan `install.php` versi terbaru yang sudah menghilangkan angka. Jika database sudah terisi, hapus database (`DROP DATABASE quote_db;`) lalu jalankan ulang `install.php`.

### Halaman admin tidak bisa diakses (terus balik ke login)
- Pastikan session berjalan (cek pengaturan PHP `session.auto_start` atau tidak ada error di log).
- Coba hapus cookie browser atau gunakan mode *private window*.

### Kutipan tidak berubah saat tombol ditekan
- Periksa apakah file `get_quote.php` ada dan bisa diakses (buka langsung di browser, seharusnya tampil JSON).
- Buka *Console* browser (F12) lihat apakah ada error JavaScript.

## 📝 Kustomisasi Lebih Lanjut

- **Menambah kutipan sendiri** bisa langsung dari dashboard admin.
- **Mengubah warna/desain** edit CSS di `index.php` dan `admin/dashboard.php`.
- **Menambah fitur ekspor/impor** bisa ditambahkan sendiri sesuai kebutuhan.

## 📄 Lisensi

Proyek ini dibuat untuk keperluan belajar dan dapat digunakan secara bebas.

## 🙏 Kontribusi

Silakan lakukan *fork* dan *pull request* untuk perbaikan atau penambahan fitur.

---

**Selamat memotivasi diri sendiri dan orang lain! 💪✨**
