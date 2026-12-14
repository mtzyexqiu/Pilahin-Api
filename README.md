# Pilahin-API (Back-End)

REST API berbasis PHP & MySQL untuk aplikasi manajemen dan pemilahan sampah **Pilahin**.

## To-Do List Setup
- **Clone Repository:** Buka terminal di folder `C:\xampp\htdocs` lalu jalankan `git clone https://github.com/mtzyexqiu/Pilahin-Api.git pilahin-api`
- **Jalankan XAMPP:** Buka XAMPP Control Panel, klik **Start** pada **Apache** dan **MySQL**.
- **Buat Database:** Buka `http://localhost/phpmyadmin` (atau `http://localhost:8080/phpmyadmin`), buat database baru bernama `pilahin`.
- **Import SQL:** Masuk ke database `pilahin`, pilih menu **Import**, lalu masukkan file `pilahin.sql` dari folder ini.
- **Cek Koneksi:** Pastikan konfigurasi database di file PHP menggunakan Host `localhost`, User `root`, Password kosong `""`, dan Database `pilahin`.
- **Uji API:** Akses `http://localhost/pilahin-api/` di browser untuk memastikan API berjalan normal.