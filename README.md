# 🎓 Smart Pre-Ordering System
### Campus Marketplace & Student Entrepreneurship Platform
**Universitas Islam Negeri Sunan Gunung Djati Bandung (UIN SGD)**

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)](https://vuejs.org)
[![Inertia.js](https://img.shields.io/badge/Inertia.js-v2-9553E9?style=for-the-badge&logo=inertia&logoColor=white)](https://inertiajs.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)

---

## 📌 1. Tentang Proyek

**Smart Pre-Ordering System** adalah platform web modern berbasis **Pre-Order (PO)** yang dirancang untuk mempermudah transaksi jual beli makanan, minuman, jajanan, dan produk kreatif di lingkungan sivitas akademika UIN Sunan Gunung Djati Bandung.

Aplikasi ini menyatukan dua ekosistem marketplace kampus dalam satu platform terpadu:
1. **UIN Canteen Marketplace**: Digitalisasi pujasera & kantin resmi kampus (Kantin GSG, Rektorat, Saintek, Student Center/Kopma, dan Kampus 2). Mahasiswa dan dosen dapat memesan makanan/minuman sebelum jam istirahat untuk menghindari antrean panjang, lengkap dengan estimasi waktu pengambilan dan nomor stan kios.
2. **Student Marketplace**: Wadah inkubator bisnis dan kewirausahaan mahasiswa UIN. Mahasiswa dapat mendaftarkan usaha kreatif mereka, mengunggah kartu tanda mahasiswa (KTM & NIM) untuk diverifikasi oleh administrator, mengatur kuota/batch PO, serta melayani pemesanan langsung dari sesama mahasiswa.

---

## 🎨 2. Desain & Filosofi Visual

Antarmuka dirancang dengan pendekatan **modern, clean, minimalis, dan mobile-first** mengusung identitas warna hijau kampus islami:

| Warna | Hex | Kegunaan |
|---|---|---|
| **Primary** | `#145C47` | Navbar, heading utama, tombol aksi primer, identitas brand |
| **Secondary** | `#2E8B68` | Hover states, card accents, pills, status aktif |
| **Accent** | `#D9F5E9` | Badge highlight, latar belakang ikon, status badge |
| **Background** | `#F8FAFC` | Slate clean canvas background untuk kenyamanan mata |
| **Text Dark** | `#0F172A` / `#1E293B` | Tipografi tegas dengan kontras tinggi |

- **Tipografi:** Google Fonts *Plus Jakarta Sans* & *Inter* untuk keterbacaan tinggi.
- **Ikonografi:** *Lucide Icons* yang serasi di seluruh halaman dan navigasi sidebar.
- **Komponen Interaktif:** Modal konfirmasi aksi status pesanan, notifikasi toast, badges status dinamis, live polling chat bar, dan 1-Click Demo Login switcher.

---

## 🚀 3. Fitur Utama

### A. Pre-Order Lifecycle & Multi-Store Split Checkout
- **Multi-Store Keranjang:** Pembeli dapat memasukkan item dari kios kantin dan toko mahasiswa ke dalam satu keranjang belanja.
- **Pemisahan Pesanan Otomatis (Order Splitting):** Saat checkout, sistem secara otomatis memecah pesanan berdasarkan masing-masing toko (*Order Number unik per toko: `PO-YYYYMMDD-XXXXX`*). Setiap penjual menerima notifikasi mandiri dan mengelola pesanan mereka secara terpisah.
- **Siklus Status Pesanan:**
  `Pending` ➔ `Confirmed` ➔ `Processing` ➔ `Ready for Pickup / Shipped` ➔ `Completed` *(dengan opsi `Rejected` / `Cancelled` yang otomatis mengembalikan kuota stok produk)*.
- **Pelacakan Waktu & Riwayat:** Dilengkapi tabel riwayat status (*timeline logs*), estimasi waktu siap diambil, catatan instruksi khusus pembeli, dan konfirmasi penyelesaian.

### B. Live Chat Interaktif
- Percakapan terisolasi antara **Pembeli** dan **Penjual** yang diikat ke toko terkait.
- Fitur auto-refresh interval polling pintar untuk memantau pesan baru secara real-time tanpa reload halaman.
- Indikator unread badge dinamis di header navbar dan bar percakapan.

### C. Sistem Ulasan & Reputasi Toko (Rating & Reviews)
- Pembeli dapat memberikan rating (1-5 bintang) dan feedback tekstual setelah pesanan berstatus `completed`.
- Rata-rata bintang toko dan produk dihitung ulang secara otomatis (*real-time aggregation*).
- Penjual dapat membalas ulasan pembeli dari panel penjual.

### D. Pendaftaran Toko Mahasiswa & Verifikasi Admin
- Mahasiswa mendaftarkan usaha dengan menyertakan nama bisnis, deskripsi, kontak WhatsApp, nomor mahasiswa (NIM), fakultas/jurusan, dan dokumen kartu mahasiswa (KTM).
- Masuk ke antrean verifikasi Administrator. Admin dapat menyetujui (*Approve*) atau menolak (*Reject*) pendaftaran dengan alasan penolakan.

---

## 👥 4. Kategori Pengguna & Hak Akses (4-Tier Roles)

Sistem autentikasi menerapkan arsitektur 4 kategori pengguna yang ketat dan terstruktur:

| Kategori Pengguna | Role Database | Mekanisme Pendaftaran | Dashboard & Hak Akses |
|---|---|---|---|
| **Super Admin** | `super_admin` | Dibuat manual via database / konfigurasi awal sistem (tidak ada pendaftaran publik). Login via menu rahasia kredensial manual di `/login`. | `/admin/dashboard` & `/admin/seller-applications`: Akses penuh mengelola pengguna, memverifikasi pengajuan toko, menyetujui/menolak toko, mengawasi transaksi & laporan kampus. |
| **Seller Admin Toko** | `seller_store` | Login Google ➔ Role awal `user` ➔ Mengajukan "Buka Toko" kategori Toko Umum (Kantin UIN) ➔ Diverifikasi & disetujui Super Admin ➔ Role otomatis naik ke `seller_store`. | `/seller/dashboard`: Mengelola stan kantin resmi, membuka/menutup sesi PO, konfirmasi pesanan masuk, update status pesanan, chat dengan pembeli. |
| **Seller Admin Mahasiswa** | `seller_student` | Login Google ➔ Role awal `user` ➔ Mengajukan "Buka Toko" kategori Toko Mahasiswa (lengkap dengan NIM, Prodi, Fakultas, & unggah KTM) ➔ Diverifikasi & disetujui Super Admin ➔ Role otomatis naik ke `seller_student`. | `/seller/dashboard`: Mengelola unit wirausaha mahasiswa, mengatur jadwal batch PO & kuota harian, mengelola stok menu homemade, chat pembeli. |
| **User / Pembeli** | `user` | **1-Click Google OAuth**: Login langsung menggunakan akun Google tanpa mengisi form panjang. | `/` (Marketplace Homepage): Mencari menu kantin & produk mahasiswa, menambah ke keranjang, checkout PO, chat penjual, dan dapat mengajukan "Buka Toko" kapan saja. |

---

### 🔄 Alur Autentikasi Google OAuth & Redirection

```
                 LOGIN / DAFTAR DENGAN GOOGLE
                              │
                              ▼
                     VALIDASI GOOGLE OAUTH
                              │
                              ▼
                 CEK DATA PENGGUNA DI DATABASE
                              │
          ┌───────────────────┴───────────────────┐
          ▼                                       ▼
    Pengguna Baru                           Pengguna Lama
          │                                       │
          ▼                                       ▼
  Buat Akun Otomatis                      Cek Status Akun
   (Role = 'user')                   (Jika is_active = false ➔ Blokir)
          │                                       │
          └───────────────────┬───────────────────┘
                              │
                              ▼
                     REDIRECT BERDASARKAN ROLE
                              │
     ┌────────────────────────┼────────────────────────┐
     ▼                        ▼                        ▼
SUPER ADMIN            SELLER STORE &            USER / PEMBELI
/admin/dashboard       SELLER STUDENT            / (Marketplace)
                      /seller/dashboard
```

*Catatan Keamanan & Integritas Data:*
- Pengguna umum dan penjual tidak perlu mengisi password manual; registrasi dan autentikasi terpadu melalui Google OAuth 2.0.
- Pengguna yang sedang mengajukan pembukaan toko tetap dapat bertransaksi dan memesan menu pre-order sebagai pembeli biasa.
- Akses seller tidak pernah diberikan otomatis hanya karena mengisi formulir; harus melalui persetujuan Super Admin dengan transaksi database (`DB::transaction`).

---

## 🛠️ 5. Arsitektur Database & Relasi

Platform menggunakan 12 tabel basis data yang saling terhubung:

```
users (id, role, name, email, phone, nim, major, ...)
  │
  ├── 1:1 ── stores (id, user_id, type['canteen'|'student'], name, is_open, is_po_open, campus_location_id, ...)
  │            ├── 1:M ── products (id, store_id, product_category_id, name, price, stock, is_available, is_preorder, ...)
  │            │            └── 1:M ── product_images
  │            ├── 1:1 ── store_verifications (id, store_id, student_id_card, status['pending'|'approved'|'rejected'])
  │            └── 1:M ── reviews (id, store_id, product_id, user_id, rating, comment, reply_comment)
  │
  ├── 1:1 ── carts (id, user_id)
  │            └── 1:M ── cart_items (id, cart_id, product_id, quantity, special_instructions)
  │
  ├── 1:M ── orders (id, order_number, user_id, store_id, status, fulfillment_type, pickup_time, total_amount, ...)
  │            ├── 1:M ── order_items (id, order_id, product_id, quantity, unit_price, subtotal)
  │            └── 1:M ── order_status_histories (id, order_id, status, notes, changed_by_user_id)
  │
  ├── 1:M ── conversations (id, store_id, buyer_id, seller_id, last_message, last_message_at)
  │            └── 1:M ── messages (id, conversation_id, sender_id, message, is_read)
  │
  └── 1:M ── app_notifications (id, user_id, title, message, link, type, is_read)
```

---

## 💻 6. Panduan Instalasi & Menjalankan Lokal

### Prasyarat
- PHP 8.3 atau 8.4 (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`)
- Composer 2.x
- Node.js 18+ & NPM
- MySQL 8.0+ (Laragon / XAMPP / Native MySQL)

### Langkah Instalasi

1. **Clone / Buka Direktori Proyek:**
   ```bash
   cd "c:\New Volume c\INFORMATIKA\SEMESTER 7\SOSIO\PROJEK AKHIR"
   ```

2. **Pastikan MySQL Aktif:**
   Pastikan service MySQL berjalan pada port `3306`. Database default yang digunakan adalah `po_systemproject`.
   *(Jika database belum ada, buat via mysql client: `CREATE DATABASE po_systemproject;`)*.

3. **Konfigurasi Environment (.env):**
   Salin `.env.example` ke `.env` jika belum ada, dan sesuaikan kredensial MySQL:
   ```env
   APP_NAME="Smart Pre-Order UIN SGD"
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=po_systemproject
   DB_USERNAME=root
   DB_PASSWORD=

   # Google OAuth Single Sign-On (Opsional untuk Live Google Auth)
   GOOGLE_CLIENT_ID=
   GOOGLE_CLIENT_SECRET=
   GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
   ```
   *(Catatan: Mode Demo Simulasi Google Auth sudah terintegrasi secara otomatis di halaman `/register` untuk pengujian lokal instan tanpa perlu API Key GCP).*

4. **Instal Dependensi PHP & Generate Key:**
   ```bash
   composer install
   php artisan key:generate
   ```

5. **Instal Dependensi Node.js & Compile Aset:**
   ```bash
   npm install
   npm run build
   ```

6. **Migrasi Database & Seed Data Demo:**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

7. **Jalankan Aplikasi:**
   - Jalankan Server Laravel:
     ```bash
     php artisan serve
     ```
   - (Opsional jika ingin hot-reloading Vue saat pengembangan):
     ```bash
     npm run dev
     ```

8. **Buka Aplikasi di Browser:**
   Akses `http://localhost:8000` atau `http://127.0.0.1:8000`.

---

## 🧪 7. Pengujian Otomatis (Automated Testing)

Aplikasi dilengkapi unit dan feature test otomatis untuk memverifikasi fungsionalitas seluruh alur kerja marketplace dan proteksi role:

```bash
php artisan test --filter=PreOrderSystemTest
```

Pengujian mencakup:
- [x] Render Landing Page publik, katalog Canteen, Student Market, dan halaman produk
- [x] Akses dashboard dan sub-panel Administrator
- [x] Akses dashboard penjual (Kantin & Mahasiswa)
- [x] Proteksi otorisasi Role (Buyer diblokir dari akses panel Admin dan Seller)
- [x] Penambahan item ke keranjang dan proses multi-store checkout
- [x] Alur progres status pesanan oleh penjual (`confirmed` ➔ `ready_for_pickup`)
- [x] Pengiriman dan polling pesan live chat antara pembeli dan penjual

---

## 📁 8. Struktur Folder Utama

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/             # Controller Admin (User, Store, Verification, Category, Orders, Reports)
│   │   │   ├── Seller/            # Controller Seller (Dashboard, Products, Orders, Store Settings, Reviews)
│   │   │   ├── BuyerOrderController.php
│   │   │   ├── CartController.php
│   │   │   ├── ChatController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── HomeController.php
│   │   │   ├── MarketplaceController.php
│   │   │   └── NotificationController.php
│   │   └── Middleware/
│   │       ├── EnsureUserIsAdmin.php
│   │       └── EnsureUserIsSeller.php
│   └── Models/                    # 16 Model Eloquent dengan relasi lengkap
├── database/
│   ├── migrations/                # 12 file migrasi terstruktur
│   └── seeders/                   # DatabaseSeeder dengan data realistik UIN Bandung
├── resources/
│   ├── js/
│   │   ├── Components/            # Navbar, Footer, ProductCard, StoreCard, Badges, Rating
│   │   ├── Layouts/               # AppLayout, SellerLayout, AdminLayout, GuestLayout
│   │   └── Pages/
│   │       ├── Admin/             # 8 Halaman panel admin
│   │       ├── Auth/              # Login (1-click demo), Register (NIM & Jurusan)
│   │       ├── Buyer/             # Cart, Checkout, Order Confirmation, Order Tracking
│   │       ├── Chat/              # Interface live chat messaging
│   │       ├── Marketplace/       # Canteen, Student Market, Store Detail, Product Detail
│   │       ├── Notifications/     # List notifikasi realtime
│   │       ├── Seller/            # 8 Halaman manajemen penjual
│   │       └── Home.vue           # Landing page utama
│   └── views/
│       └── app.blade.php          # Root HTML template
├── routes/
│   ├── auth.php                   # Rute autentikasi Breeze
│   └── web.php                    # 93 Rute aplikasi terorganisir rapi
└── tests/
    └── Feature/
        └── PreOrderSystemTest.php # Test suite lengkap
```

---

## 👨‍💻 Pengembang
Dikembangkan untuk memenuhi **Projek Akhir Sosiopreneurship / Informatika** UIN Sunan Gunung Djati Bandung.
Memberdayakan UMKM kantin kampus dan mencetak wirausahawan muda mahasiswa berbasis teknologi digital.
#   S M A R T - P O - S Y S T E M - S O S I O  
 