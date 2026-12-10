# Website Kelas Online Sederhana

Website sederhana untuk sebuah lembaga pelatihan teknologi. Pengunjung dapat melihat kelas online dan mendaftar lewat **Landing Page**, sedangkan pengelola mengatur seluruh data lewat **Dashboard Admin**.

Dibuat untuk Technical Test Magang Web Developer 2027 (Future Generation Technology).

Penulis: Yudri Yani

## Versi yang Digunakan

| Komponen | Versi |
|---|---|
| PHP | 8.3.30 |
| Laravel | 13.46.0 |
| Database | MySQL 8.4 (Laragon) |
| Composer | untuk manajemen dependensi |

Aplikasi juga kompatibel dengan PHP 8.3 ke atas.

## Template dan Pustaka Pihak Ketiga

Semua dimuat lewat CDN, jadi **perangkat membutuhkan koneksi internet** agar tampilan muncul dengan benar.

| Bagian | Template / Framework | Sumber | Lisensi |
|---|---|---|---|
| Dashboard Admin | Tabler 1.0.0 | https://tabler.io | MIT |
| Landing Page | Bootstrap 5.3.3 | https://getbootstrap.com | MIT |

Konten kelas adalah data contoh (dummy) dari seeder. Landing Page memakai gradasi warna CSS sebagai hero, sehingga tidak ada gambar pihak ketiga.

## Fitur

**Landing Page (Pengunjung)**
- Hero, daftar kelas, detail kelas, dan informasi kontak
- Hanya kelas berstatus *published* yang tampil
- Pencarian kelas, filter berdasarkan kategori, dan pagination
- Formulir pendaftaran kelas (nama, email, nomor telepon) dengan validasi dan pesan error yang jelas
- Satu email tidak dapat mendaftar dua kali di kelas yang sama
- Tampilan responsif (HP dan komputer)

**Dashboard Admin**
- Login dan logout, dashboard hanya dapat diakses setelah login
- Ringkasan: jumlah kelas, jumlah pendaftar, dan 5 pendaftar terbaru
- CRUD Kategori (satu kategori memiliki banyak kelas)
- CRUD Kelas: judul, deskripsi, kategori, instruktur, harga/gratis, gambar, status (draft/published)
- Gambar kelas disimpan memakai Storage Laravel
- Daftar pendaftar per kelas dan ubah status (pending, diterima, ditolak)
- Pencarian dan pagination pada daftar kelas dan kategori

**Ketentuan teknis yang dipenuhi**
- Migration dan Seeder (`php artisan migrate --seed`)
- Relasi Eloquent (`hasMany`, `belongsTo`)
- Form Request dan validasi dengan pesan bahasa Indonesia
- Layout dan komponen Blade yang dipakai ulang
- Enum PHP untuk status kelas (`CourseStatus`) dan status pendaftar (`RegistrationStatus`)

## Cara Instalasi

### Prasyarat
- PHP 8.3 atau lebih baru (ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer
- MySQL, MariaDB, atau PostgreSQL
- Git

### Langkah-langkah

1. Clone repository dan masuk ke foldernya:
   ```bash
   git clone https://github.com/yudriyani/WEBSITE-KELAS-ONLINE-SEDERHANA.git
   cd WEBSITE-KELAS-ONLINE-SEDERHANA
   ```

2. Pasang dependensi:
   ```bash
   composer install
   ```

3. Salin file environment lalu buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Di Windows (CMD/PowerShell), ganti perintah pertama dengan `copy .env.example .env`.

4. Buat database kosong, misalnya `kelas_online`, lalu sesuaikan bagian ini di file `.env`:
   ```env
   APP_NAME="Kelas Online"
   APP_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kelas_online
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Jika database belum ada, perintah `php artisan migrate` pada langkah berikutnya akan menawarkan untuk membuatkannya.

5. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```

6. Buat tautan penyimpanan agar gambar kelas dapat tampil:
   ```bash
   php artisan storage:link
   ```

7. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```
   - Landing Page: http://127.0.0.1:8000
   - Login Admin: http://127.0.0.1:8000/login

## Akun Admin

| Email | Password |
|---|---|
| `admin@kelasonline.test` | `password` |

Akun ini dibuat otomatis oleh seeder. Ganti password-nya jika aplikasi dipasang di server yang dapat diakses publik.

Seeder juga membuat 4 kategori dan 12 kelas contoh (sebagian berstatus *draft*, untuk menunjukkan bahwa kelas draft tidak tampil di Landing Page).

## Struktur Database

Tabel utama:

- `categories`: id, name
- `courses`: id, category_id (FK), title, description, instructor, price (0 = gratis), image, status
- `registrations`: id, course_id (FK), name, email, phone, status, dengan **unique (course_id, email)**
- `users`: akun admin

Relasi: satu kategori memiliki banyak kelas, dan satu kelas memiliki banyak pendaftar. Tabel lain di database (`migrations`, `sessions`, `cache`, `jobs`, dan sebagainya) adalah tabel bawaan Laravel.

## Struktur Kode Penting

```
app/
├── Enums/                  CourseStatus, RegistrationStatus
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          Dashboard, Category, Course, Registration
│   │   ├── AuthController.php
│   │   ├── LandingController.php
│   │   └── CourseRegistrationController.php
│   └── Requests/           Form Request untuk validasi
└── Models/                 Category, Course, Registration, User
resources/views/
├── layouts/                admin.blade.php, landing.blade.php
├── components/             alert.blade.php
├── admin/                  dashboard, categories, courses, registrations
├── auth/                   login
└── landing/                home, show
```

## Dokumen Analisis dan Perancangan

Berisi daftar kebutuhan fungsional, use case diagram, dan ERD.

- Tautan dokumen: https://drive.google.com/drive/folders/12v2D2dSh8RffnxFLgV4UNK91Oxzq4bWW?usp=sharing

## Fitur yang Belum Dikerjakan

Seluruh fitur sudah dikerjakan. Fitur bonus berikut **belum dikerjakan**:

- Ekspor data pendaftar ke CSV atau Excel
- Halaman blog atau artikel
- Email konfirmasi saat pendaftaran
- Automated test (Pest atau PHPUnit)
- Hosting aplikasi secara online

Alasannya, waktu pengerjaan difokuskan pada fitur wajib dan dokumentasi terlebih dahulu.

## Catatan

- Gambar kelas yang diunggah disimpan di `storage/app/public/courses` dan diakses lewat `public/storage`.
- Ukuran maksimal gambar 2 MB dengan format JPG, PNG, atau WEBP.