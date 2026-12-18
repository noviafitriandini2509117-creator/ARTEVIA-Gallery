# Artevia Gallery

Sistem informasi GLAM (Gallery, Library, Archive, Museum) berbasis web untuk **Artevia Gallery**, galeri seni rupa. Aplikasi ini mendigitalkan data koleksi karya, seniman, dan pameran agar dapat ditelusuri pengunjung dan dikelola petugas secara terpusat.

Dibuat untuk Tugas Terstruktur 15 mata kuliah Pemrograman Web (DKPD236013).

## Fitur

**Pengunjung**
- Beranda dan katalog koleksi dinamis dari database
- Pencarian koleksi, termasuk pencarian langsung (AJAX)
- Detail koleksi dan profil seniman
- Informasi pameran dan pengecekan status pameran
- Daftar akun, login, dan logout pengunjung
- Formulir [isi fungsi formulir.php, misalnya pendaftaran kunjungan]

**Admin / Petugas**
- Login dan logout dengan sesi (session)
- Dashboard admin
- Tambah, ubah, dan hapus data koleksi (dengan unggah gambar)
- Tambah, ubah, dan hapus data pameran

## Teknologi

- PHP Native dengan mysqli
- MySQL / MariaDB
- HTML5, CSS3, JavaScript (AJAX untuk pencarian)
- Apache (XAMPP)

## Struktur Folder

```
ARTEVIA-Gallery/
├── assets/                  # gambar dan aset statis
├── database/                # file SQL (skema dan data awal)
├── layout/                  # tampilan bersama (header, footer, navbar)
├── model/                   # kueri dan akses data
├── service/                 # koneksi database dan logika pendukung
├── uploads/                 # gambar koleksi yang diunggah
├── index.php                # beranda
├── katalog.php              # katalog koleksi
├── koleksi.php              # kelola data koleksi (admin)
├── detail_koleksi.php       # detail koleksi
├── tambah_koleksi.php       # tambah koleksi
├── edit_koleksi.php         # ubah koleksi
├── hapus_koleksi.php        # hapus koleksi
├── seniman.php              # daftar seniman
├── detail_seniman.php       # profil seniman
├── pameran.php              # daftar pameran (publik)
├── data_pameran.php         # data pameran
├── cek_pameran.php          # cek status pameran
├── kelola_pameran.php       # kelola pameran (admin)
├── tambah_pameran.php       # tambah pameran
├── edit_pameran.php         # ubah pameran
├── hapus_pameran.php        # hapus pameran
├── cari.php                 # halaman pencarian
├── cari_ajax.php            # pencarian AJAX
├── formulir.php             # [isi fungsi]
├── login.php  logout.php    # autentikasi admin
├── dashboard.php            # dashboard admin
├── daftar_pengunjung.php    # registrasi pengunjung
├── login_pengunjung.php     # login pengunjung
├── logout_pengunjung.php    # logout pengunjung
└── style.css                # stylesheet utama
```

## Cara Menjalankan

1. Instal [XAMPP](https://www.apachefriends.org/), lalu jalankan **Apache** dan **MySQL**.
2. Salin folder proyek ke `C:\xampp\htdocs\ARTEVIA-Gallery`.
3. Buka `http://localhost/phpmyadmin`, buat database baru bernama `[nama_database]`.
4. Pilih database tersebut, klik tab **Import**, lalu pilih file `database/[nama_file].sql`.
5. Cek pengaturan koneksi di `service/[nama_file_koneksi].php` (host `localhost`, user `root`, password kosong untuk XAMPP bawaan).
6. Buka `http://localhost/ARTEVIA-Gallery` di browser.

## Akun Contoh

| Peran | Username | Password |
| --- | --- | --- |
| Admin | [admin] | [artevia123] |
| Pengunjung | [email] | [password email] |

## Pembuat

Novia Fitriandini, NIM [250911721625], Offering [B]
