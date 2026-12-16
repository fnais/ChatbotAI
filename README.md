# Studyly — PHP + MySQL

Prototype website untuk skripsi:
**Pengembangan Studyly sebagai Chatbot Berbasis Artificial Intelligence untuk Mendukung Study Skills Mahasiswa**

## Teknologi
- PHP 8+
- MySQL / MariaDB
- PDO
- HTML + CSS
- Tanpa framework

## Cara menjalankan
1. Install XAMPP/Laragon.
2. Salin folder `studyly_php` ke `htdocs` (XAMPP) atau folder web server Laragon.
3. Jalankan Apache dan MySQL.
4. Buka phpMyAdmin.
5. Import `database/studyly.sql`.
6. Cek `config/database.php`:
   - database: studyly
   - username: root
   - password: sesuaikan MySQL
7. Buka:
   `http://localhost/studyly_php/`

## Catatan AI
Prototype chat saat ini memakai respons berbasis aturan agar dapat langsung dijalankan tanpa API key.
Untuk versi skripsi yang benar-benar menggunakan AI, fungsi `studylyResponse()` pada `chat.php`
dapat diganti dengan pemanggilan API model AI. Jangan menyimpan API key di frontend; simpan di
server/environment variable.

## Struktur
config/          koneksi database
database/        SQL database
includes/        header/footer
assets/css/      stylesheet
index.php        halaman utama
chat.php         chatbot
tasks.php        manajemen tugas
materials.php    materi study skills
login.php        login
register.php     registrasi
logout.php       logout
