# Website Company Profile & CMS CRUD (Laravel)

Platform digital resmi perusahaan berupa **Website Company Profile** responsif (*Mobile-First*) dan **Content Management System (CMS)** berbasis Laravel 12 dengan *Role-Based Access Control* (RBAC), antarmuka modern gelap (*CMS Studio Dark Mode*), serta optimasi SEO teknis.

---

## Fitur Utama

### 1. Halaman Publik
- **Beranda Interaktif:** Hero Slideshow dinamis, Bento Grid Tentang Perusahaan & Statistik, *Interactive Services Explorer*, Portofolio Terpilih, Artikel Terbaru, Carousel Testimoni & Klien, serta Banner CTA.
- **Tentang Kami & Tim:** Profil lengkap perusahaan, visi & misi, serta jajaran pengurus/tim.
- **Layanan & Detail Layanan:** Daftar layanan lengkap beserta halaman detail dengan konten kaya (*rich text*).
- **Portofolio & Filter Kategori:** Galeri proyek dengan filter kategori dinamis dan *lightbox preview*.
- **Artikel / Blog & Pencarian:** Daftar publikasi dengan pencarian kata kunci dan filter kategori.
- **Kontak Kami:** Informasi kontak perusahaan, integrasi Google Maps, tombol WhatsApp melayang (*Floating WhatsApp*), dan formulir pesan dengan proteksi *Anti-Spam Honeypot* & *Rate Limiting*.

### 2. Admin Panel / CMS (`/admin/login`)
- **Dashboard Analitik:** Ringkasan statistik konten dan grafik visual.
- **Role-Based Access Control (RBAC):** Pemisahan hak akses antara `super_admin` (akses penuh termasuk pengaturan perusahaan, SEO halaman statis, dan manajemen user) dan `editor` (pengelolaan konten harian).
- **Manajemen Konten Lengkap (CRUD):** Hero Slider, Layanan (CKEditor WYSIWYG), Portofolio & Kategori (Multi-upload galeri), Artikel/Blog & Kategori, Tim, Klien, Testimoni, Pesan Masuk (+ fitur Export CSV), Pengaturan Perusahaan, serta Pengaturan SEO Halaman Statis.

### 3. Keamanan & Performa
- Proteksi **CSRF**, sanitasi input HTML terhadap **XSS** (`mews/purifier`), dan *throttle* pada form publik.
- Kompresi gambar dan konversi otomatis ke format **WebP** menggunakan Intervention Image.
- Caching pengaturan perusahaan (`Cache::remember` dengan *auto-flush* saat pembaruan).
- Dynamic `sitemap.xml`, `robots.txt`, serta tag Open Graph (OG Tags).

---

## Persyaratan Sistem
- **PHP** >= 8.2 (wajib mengaktifkan ekstensi `gd`, `mbstring`, `pdo_mysql`, `openssl`, `curl`, `fileinfo`, `xml`)
- **Composer** 2.x
- **Database:** MySQL 8.0+ / MariaDB 10.6+
- **Node.js** >= 18.x & **NPM**

---

## Panduan Instalasi Lokal (Laragon / XAMPP)

1. **Clone Repository & Masuk ke Direktori Proyek**
   ```bash
   git clone <url-repository-anda> company-profile
   cd company-profile

2. **Install Dependensi PHP & Frontend**
   ```bash
   composer install
   npm install

3. Konfigurasi Environment (.env)
Salin file .env.example menjadi .env, lalu sesuaikan pengaturan koneksi database:
Bash

cp .env.example .env
php artisan key:generate

Buka file .env dan atur konfigurasi database Anda:
Code snippet

APP_NAME="PT Radar Teknologi Komputer"
APP_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=company_profile
DB_USERNAME=root
DB_PASSWORD=

4. Migrasi Database, Seeder & Storage Link
Jalankan perintah berikut untuk membuat seluruh tabel, mengisi data awal beserta akun admin, dan menghubungkan folder penyimpanan gambar:
Bash

php artisan migrate --seed
php artisan storage:link

5. Compile Asset & Jalankan Server Lokal
Bash

npm run build
php artisan serve

Buka browser dan akses:

    Website Publik: http://127.0.0.1:8000

    Admin Panel: http://127.0.0.1:8000/admin/login

    Dynamic Sitemap: http://127.0.0.1:8000/sitemap.xml

Panduan Deployment Server Produksi

1. Upload source code ke server/hosting dan arahkan Document Root web server (Nginx/Apache) ke folder /public.

2. Pastikan file .env pada server diatur ke mode produksi:

Code snippet

APP_ENV=production
APP_DEBUG=false
APP_URL=[https://domain-perusahaan-anda.com](https://domain-perusahaan-anda.com)

3. Jalankan instalasi paket produksi, migrasi database, symbolic link storage, dan caching konfigurasi:
Bash

composer install --no-dev --optimize-autoloader
npm install && npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize

4. Pastikan izin folder (permission) storage/ dan bootstrap/cache/ dapat ditulis oleh web server (chmod -R 775 storage bootstrap/cache).

5. Perbarui URL Sitemap: di dalam file public/robots.txt agar sesuai dengan domain produksi.

Akun Default Admin PanelGunakan kredensial berikut untuk masuk melalui halaman /admin/login:
Role
Super Admin
Editor

Email
admin@company.com
editor@company.com

Password
password123
password123

Hak Akses
Akses penuh seluruh modul CMS, Pengaturan Perusahaan, SEO, & Manajemen User
Pengelolaan konten (Slider, Layanan, Portofolio, Artikel, Tim, Klien, Testimoni, Pesan)

Catatan Keamanan: Segera ubah password akun default setelah melakukan deployment ke server produksi.


---

### Langkah Terakhir: Simpan & Commit ke Git (Terminal VS Code)
Setelah menyimpan `README.md` (`Ctrl + S`), jalankan perintah berikut di terminal VS Code untuk memastikan aset bersih dan semuanya tercatat rapi di Git:

```bash
php artisan optimize:clear
npm.cmd run build
git init
git add .
git commit -m "feat: implementasi lengkap website company profile dan cms laravel sesuai PRD"