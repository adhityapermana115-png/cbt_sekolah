# CBT SEKOLAH
### Computer Based Test – Digital Examination Management System

**CBT Sekolah** adalah aplikasi *Computer Based Test* (CBT) berbasis web yang dikembangkan untuk membantu sekolah dalam melaksanakan kegiatan ujian secara digital. Sistem ini dirancang untuk mempermudah pengelolaan administrasi ujian, pengaturan data akademik, serta pemantauan aktivitas siswa selama ujian berlangsung.

Proyek ini dikembangkan sebagai alternatif sistem ujian konvensional yang masih menggunakan kertas, dengan menghadirkan platform digital yang lebih praktis, terstruktur, dan mudah digunakan.

Repository ini dibagikan secara gratis dan terbuka agar dapat dipelajari, digunakan sebagai referensi, dimodifikasi, maupun dikembangkan lebih lanjut oleh pelajar, developer, dan institusi pendidikan.

---

## 📌 Tentang Proyek

CBT Sekolah merupakan sistem ujian digital yang mengintegrasikan kebutuhan administrasi dan pelaksanaan ujian dalam satu aplikasi.

Sistem memiliki dua bagian utama:

**1. Admin Panel**

Panel administrasi yang digunakan untuk mengelola data dan konfigurasi sistem, mempersiapkan ujian, serta memantau aktivitas peserta.

**2. Student Application**

Halaman yang digunakan oleh siswa untuk mengakses akun, melihat informasi ujian, dan mengikuti ujian sesuai ketentuan yang ditetapkan administrator.

---

## ✨ Fitur Sistem

### 🖥️ Administrator Panel

- Dashboard administrasi.
- Manajemen data siswa.
- Manajemen data kelas.
- Manajemen mata pelajaran.
- Manajemen dan pengaturan ujian.
- Pengelolaan jadwal ujian.
- Monitoring aktivitas peserta.
- Pemantauan pelanggaran ujian.
- Pengelolaan pengumuman.
- Pengaturan sistem.

### 📱 Student Application

- Login menggunakan akun siswa.
- Dashboard siswa.
- Informasi ujian yang tersedia.
- Akses pengerjaan soal.
- Informasi waktu dan status ujian.
- Profil akun siswa.

### 🔒 Sistem Pengawasan

- Monitoring aktivitas peserta selama ujian.
- Pencatatan aktivitas yang dianggap sebagai pelanggaran.
- Pemantauan status peserta melalui panel administrator.

*Catatan: Ketersediaan dan mekanisme setiap fitur mengikuti implementasi pada versi aplikasi yang digunakan.*

---

## 🔐 Akun Login Demo

Untuk mempermudah proses pengujian, tersedia akun administrator demo berikut:

| Informasi | Keterangan |
|---|---|
| Role | Administrator |
| Username | `admim.smakom` |
| Password | `Admin123` |
| Akses | Admin Panel |

**Penting:**
- Akun tersebut disediakan untuk keperluan demonstrasi dan pengujian.
- Jangan menggunakan password demo untuk instalasi produksi.
- Ganti kredensial setelah melakukan instalasi pribadi.
- Jangan menyimpan password asli atau kredensial database di repository publik.

---

## 🛠️ Teknologi yang Digunakan

Proyek ini menggunakan beberapa teknologi pengembangan web:

| Teknologi | Kegunaan |
|---|---|
| HTML5 | Struktur halaman aplikasi |
| CSS3 | Desain dan tata letak antarmuka |
| JavaScript | Interaksi dan fungsi frontend |
| PHP | Pemrosesan backend |
| MySQL | Pengelolaan database |
| Apache | Web server |
| XAMPP | Lingkungan pengembangan lokal |

---

## 💻 Persyaratan Instalasi

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

- Windows, Linux, atau sistem operasi yang mendukung PHP.
- XAMPP atau web server sejenis.
- PHP dengan versi yang kompatibel.
- MySQL atau MariaDB.
- Browser modern seperti Google Chrome, Microsoft Edge, atau Firefox.

---

## 🚀 Cara Instalasi

Ikuti langkah berikut untuk menjalankan CBT Sekolah secara lokal.

**1. Download Repository**

Download repository ini melalui tombol:

`Code → Download ZIP`

Atau gunakan Git:

```bash
git clone https://github.com/USERNAME/cbt_sekolah.git
```

**2. Pindahkan Folder**

Ekstrak folder aplikasi ke direktori:

```text
C:\xampp\htdocs\cbt_sekolah
```

**3. Jalankan XAMPP**

Aktifkan:
- Apache
- MySQL

**4. Buat Database**

Buka phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Buat database sesuai konfigurasi aplikasi, kemudian import file:

```text
database.sql
```

**5. Konfigurasi Database**

Salin file:

```text
config.example.php
```

Menjadi:

```text
config.php
```

Sesuaikan konfigurasi database dengan lingkungan lokal:

```php
Host     : localhost
Username : root
Password : 
Database : sesuaikan dengan konfigurasi aplikasi
```

**6. Jalankan Aplikasi**

Buka browser dan akses:

```text
http://localhost/cbt_sekolah
```

Login menggunakan akun demo administrator yang tersedia di bagian atas.

---

## 📂 Struktur Repository

```text
cbt_sekolah/
│
├── admin.php
├── siswa.php
├── index.php
├── db.php
├── config.example.php
├── database.sql
├── .htaccess
├── .gitignore
└── README.md
```

---

## 🎯 Tujuan Pengembangan

CBT Sekolah dikembangkan dengan beberapa tujuan:

1. Membantu sekolah beralih dari sistem ujian konvensional menuju ujian digital.
2. Mempermudah administrator dalam mengelola kebutuhan ujian.
3. Menyediakan sistem pengelolaan data akademik yang terstruktur.
4. Membantu pemantauan aktivitas siswa selama ujian.
5. Mengurangi ketergantungan terhadap administrasi ujian berbasis kertas.
6. Menjadi media pembelajaran dan pengembangan teknologi bagi pelajar maupun developer.

---

## 🔄 Status Pengembangan

**Development – Dalam Pengembangan**

Proyek ini masih dapat mengalami perubahan, baik dari sisi tampilan, fitur, struktur kode, maupun sistem database.

Pembaruan akan dilakukan secara bertahap untuk meningkatkan stabilitas, fungsionalitas, keamanan, dan pengalaman pengguna.

---

## 🗺️ Rencana Pengembangan

Beberapa pengembangan yang direncanakan:

- Penyempurnaan UI/UX administrator.
- Optimalisasi tampilan aplikasi siswa.
- Pengembangan sistem monitoring.
- Peningkatan keamanan autentikasi.
- Optimalisasi performa aplikasi.
- Pengembangan kompatibilitas perangkat mobile.
- Penyempurnaan pengelolaan data dan laporan ujian.

---

## 🤝 Kontribusi

Kontribusi dari siapa saja sangat terbuka untuk membantu pengembangan proyek ini.

Kamu dapat berkontribusi melalui:

- Melaporkan bug atau kesalahan sistem.
- Memberikan saran pengembangan fitur.
- Mengusulkan peningkatan tampilan.
- Memperbaiki kode yang kurang optimal.
- Mengembangkan fitur tambahan.

Silakan gunakan fitur **Issues** atau **Pull Requests** pada GitHub untuk menyampaikan kontribusi.

---

## 📜 Lisensi

Proyek ini direncanakan menggunakan lisensi **MIT License**.

Pengguna dapat mempelajari, menggunakan, memodifikasi, dan mendistribusikan ulang kode sesuai ketentuan lisensi MIT setelah file LICENSE resmi ditambahkan ke repository.

---

## 👨‍💻 Developer

**Adhitya Permana**

Student Developer | Web Development | Software Enthusiast

Proyek ini merupakan salah satu bentuk pembelajaran dan pengembangan kemampuan dalam bidang pemrograman web, pengelolaan database, serta pengembangan sistem informasi pendidikan.

---

## ⭐ Dukungan Proyek

Jika proyek ini bermanfaat, kamu dapat memberikan dukungan dengan cara:

- Memberikan ⭐ Star pada repository.
- Membagikan repository kepada teman atau komunitas developer.
- Memberikan masukan dan laporan bug.
- Mengembangkan proyek sesuai kebutuhan.

Terima kasih telah mengunjungi dan menggunakan **CBT Sekolah**.

**CBT SEKOLAH — Digitalizing School Examinations.**

Developer : Adhitya Permana Putra
