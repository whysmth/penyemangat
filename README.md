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
