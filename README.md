# Pilahin-API (Back-End)

REST API berbasis PHP & MySQL untuk aplikasi manajemen dan pemilahan sampah **Pilahin**.

---

## Prasyarat Sistem
* **XAMPP** (Apache & MySQL / MariaDB)
* **Git**

---

## Langkah Instalasi & Setup

### 1. Clone Repository ke Folder `htdocs`
Buka terminal (CMD / PowerShell / Git Bash), lalu jalankan perintah berikut:
```bash
cd C:\xampp\htdocs
git clone https://github.com/mtzyexqiu/Pilahin-Api.git pilahin-api
cd pilahin-api
2. Jalankan Server Lokal (XAMPP)
Buka XAMPP Control Panel.

Klik Start pada modul Apache dan MySQL.

3. Buat Database & Import File SQL
Buka phpMyAdmin di browser:

Default: http://localhost/phpmyadmin

Jika Apache memakai port 8080: http://localhost:8080/phpmyadmin

Klik menu Baru (New) di panel kiri, lalu buat database dengan nama pilahin.

Pilih database pilahin, buka tab Impor (Import), lalu pilih file pilahin.sql yang ada di dalam folder pilahin-api.

Klik Impor / Go di bagian bawah dan tunggu hingga proses selesai.

4. Cek Konfigurasi Koneksi Database
Buka file konfigurasi koneksi database PHP di dalam folder pilahin-api dan pastikan nilainya sesuai dengan pengaturan XAMPP lokal kamu:

Host: localhost

Username: root

Password: "" (kosong)

Database: pilahin

5. Uji Coba API
Buka alamat berikut di browser atau Postman untuk memastikan API berjalan normal:

http://localhost/pilahin-api/ (atau http://localhost:8080/pilahin-api/)

Langkah Selanjutnya
Setelah back-end aktif, lanjutkan instalasi front-end di repository Pilahin-Apps.