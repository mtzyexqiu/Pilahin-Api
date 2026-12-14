# Pilahin-API (Back-End)

## To-Do List Setelah `git clone`

1. **Clone repository ke folder `htdocs` XAMPP:**
   ```bash
   cd C:\xampp\htdocs
   git clone [https://github.com/mtzyexqiu/NAMA-REPO-API-KAMU.git](https://github.com/mtzyexqiu/NAMA-REPO-API-KAMU.git) pilahin-api
   cd pilahin-api

   Jalankan XAMPP:

Buka XAMPP Control Panel, lalu klik Start pada Apache dan MySQL.

Buat database & import SQL:

Buka http://localhost/phpmyadmin (atau http://localhost:8080/phpmyadmin jika Apache menggunakan port 8080).

Buat database baru dengan nama pilahin.

Import file pilahin.sql yang ada di folder repository ini ke database pilahin.

Sesuaikan konfigurasi database:

Buka file koneksi database PHP dan pastikan pengaturannya sesuai dengan XAMPP lokal:

Host: localhost

Username: root

Password: "" (kosong)

Database: pilahin

Uji endpoint API:

Akses http://localhost/pilahin-api/ (atau sesuaikan port Apache) di browser untuk memastikan API berjalan normal.