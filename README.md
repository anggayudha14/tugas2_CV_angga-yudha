# Tugas 2 - CV Editable dengan Database (PHP + MySQL)

Kelanjutan dari **Tugas 1** (CV statis HTML). Pada tugas ini, aplikasi CV dapat
diedit oleh pengguna melalui form `edit_profile.php`, dan hasil editannya
disimpan ke dalam basis data MySQL.

## Struktur File
- `index.php` — Menampilkan CV, datanya diambil langsung dari database.
- `edit_profile.php` — Form untuk mengedit data profil, hasil edit disimpan ke database.
- `config.php` — Koneksi ke database MySQL (mysqli).
- `database.sql` — Skema tabel `profil` beserta data awal.
- `IMG-20230910-WA0020.jpg` — Foto profil.

## Field yang Dapat Diedit
| Kategori       | Field                                   |
|----------------|------------------------------------------|
| Informasi Dasar| Nama Lengkap, Judul/Posisi, Universitas   |
| Kontak         | No. Telepon, Email, Instagram, GitHub     |
| Profil         | Deskripsi profil (teks bebas)              |
| Akademik       | IPK, Semester                              |

## Cara Menjalankan (XAMPP / Laragon)
1. Install XAMPP dan aktifkan **Apache** & **MySQL**.
2. Salin folder project ini ke `htdocs/` (XAMPP) atau `www/` (Laragon).
3. Buka **phpMyAdmin**, lalu import file `database.sql` (akan otomatis
   membuat database `cv_db` dan tabel `profil` beserta data awal).
4. Sesuaikan kredensial database di `config.php` jika perlu (default:
   host `localhost`, user `root`, password kosong).
5. Buka browser ke `http://localhost/Tugas2_CV_Angga-Yudha/index.php`.
6. Klik tombol **Edit Profil** untuk mengubah data, lalu klik **Simpan
   Perubahan** — data akan langsung ter-update di database dan tampilan CV.

## Alur Kerja
1. `index.php` mengambil data dari tabel `profil` (query `SELECT`) dan
   menampilkannya ke tampilan CV (mempertahankan desain AdminLTE dari Tugas 1).
2. Tombol "Edit Profil" mengarah ke `edit_profile.php`, yang menampilkan
   form ter-isi otomatis (pre-filled) dengan data saat ini.
3. Saat form disubmit, `edit_profile.php` menjalankan query `UPDATE`
   ke tabel `profil`, kemudian redirect kembali ke `index.php` yang telah
   menampilkan data terbaru.

## Link Repository Tugas 1 (referensi awal)
https://github.com/anggayudha14/Tugas1_CV_Angga-Yudha
