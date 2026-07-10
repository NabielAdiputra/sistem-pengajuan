# Sistem Pengajuan Transaksi Pengeluaran (Workflow Approval)

Aplikasi berbasis Web ini dibangun menggunakan framework Laravel untuk memenuhi kualifikasi Tes IT Web Application Developer. Sistem ini mengelola alur birokrasi pengajuan dana kantor secara berjenjang berdasarkan hak akses (RBAC) dan nominal transaksi.

## 🚀 Fitur Utama & Aturan Bisnis
1. **Multi-Role (RBAC):** Mendukung akun Staff, Supervisor (SPV), Manager, Direktur, dan Finance.
2. **Dynamic Workflow:** 
   - Kategori `PO Produk` langsung melompat ke approval Direktur.
   - Kategori lainnya bernilai > Rp 5.000.000 memerlukan approval SPV dan Manager.
   - Nilai > Rp 10.000.000 berlanjut hingga approval Direktur.
3. **Secure Action State:** Tombol persetujuan otomatis hilang (`✓ Sudah Diproses`) jika pengajuan sudah bergeser ke tahapan antrean berikutnya.
4. **Document Attachment:** Mendukung upload lampiran nota/PDF maksimal 5 MB menggunakan Laravel Storage.

---

## 🛠️ Panduan Instalasi Project

Ikuti langkah-langkah berikut untuk menjalankan project di lingkungan lokal (XAMPP):

1. **Clone Repository**
```bash
git clone https://github.com/NabielAdiputra/sistem-pengajuan.git
cd sistem-pengajuan

   Instalasi Dependency Composer

1. Bash
    composer install

2. Konfigurasi Environment

Duplikat file .env.example menjadi .env

Buka file .env dan sesuaikan pengaturan database Anda:

Cuplikan kode
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_pengajuan
DB_USERNAME=root
DB_PASSWORD=

3. Generate Security Key

Bash
php artisan key:generate

4. Migrate dan Database Seeding
Pastikan Apache & MySQL di XAMPP sudah menyala dan database sudah dibuat di phpMyAdmin.

Bash
php artisan migrate --seed

5. Hubungkan Storage Link (Untuk Lampiran)

Bash
php artisan storage:link

6. Jalankan Server Lokal

Bash
php artisan serve

Aplikasi dapat diakses melalui browser di alamat: http://localhost:8080/dashboard

🔑 Akun Login Uji Coba (Testing Credentials)
Anda dapat menggunakan akun-akun di bawah ini untuk menguji fungsionalitas workflow:

Format: Role, Email, Password

Staff, staff@test.com, password

Supervisor (SPV), spv@test.com, password

Manager, manager@test.com, password

Direktur, direktur@test.com, password

Finance, finance@test.com, password

Dibuat oleh Mochamad Nabiel Adiputra untuk Tes IT Developer.  