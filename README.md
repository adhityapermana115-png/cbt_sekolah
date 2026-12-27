# CBT SMAKOM

Aplikasi ujian berbasis web (PHP + MySQL), soal memakai Google Form.

## Lokal (XAMPP)
1. Salin folder ke `htdocs`, nyalakan Apache dan MySQL.
2. Buka `http://localhost/cbt-smakom/admin.php`, login pertama membuat akun admin.

## Online (hosting PHP 7.4+ dengan Apache/LiteSpeed)
1. Buat database dan user database di panel hosting, impor `database.sql`.
2. Salin `config.example.php` jadi `config.php`, isi database dan `admin_user` / `admin_pass` (min. 8 karakter).
3. Unggah semua file (termasuk `.htaccess`), aktifkan HTTPS.
4. Buka `admin.php`, login dengan akun tadi, lalu kosongkan `admin_pass`.
5. Siswa membuka `siswa.php`.

Di Nginx `.htaccess` diabaikan: blokir sendiri `config.php`, `sesi/`, dan `database.sql`.

## Batasan
- Web tidak bisa mengunci HP; pelanggaran hanya dideteksi.
- Dua admin yang mengubah data bersamaan bisa saling menimpa.
