# 📌 Forum Alumni

Forum Alumni adalah aplikasi berbasis web yang dibangun dengan Laravel, berfungsi sebagai wadah komunikasi antar alumni.  
Alumni dapat membuat postingan, membalas komentar, dan saling berinteraksi dalam forum.  
Admin bertugas memverifikasi akun alumni baru serta memoderasi konten yang ada.

---

## 🚀 Tech Stack
- **Backend**: Laravel 12 (PHP 8.2+)  
- **Frontend**: Blade (Laravel Blade Template Engine + TailwindCSS)  
- **Database**: MySQL  
- **Integrasi**: Mailtrap.io (untuk verifikasi akun via email)  

---

## 👥 Roles
### 🔹 Admin
- Kelola alumni (verifikasi akun baru: setujui/tolak)  
- Moderasi postingan & komentar  
- Hapus konten yang tidak sesuai  
- Pantau aktivitas forum  

### 🔹 Alumni
- Registrasi/Login (menunggu verifikasi admin)  
- Membuat postingan/topik baru  
- Membalas komentar  
- Edit profil pribadi  

---

## 📄 Halaman & Fitur
- **Authentication**:  
  Alumni register → status `pending` → menunggu verifikasi admin.  
  Login hanya bisa dilakukan jika status sudah `approved`.  
  Reset password via email.  

- **Landing Page**:  
  List postingan terbaru, kategori forum, tombol login/register.  

- **Dashboard Alumni**:  
  - Profil alumni (biodata, angkatan, foto)  
  - Daftar postingan sendiri  
  - Komentar  
  - Buat topik baru, balas komentar  

- **Dashboard Admin**:  
  - Verifikasi alumni baru (setujui/tolak)  
  - Moderasi postingan & komentar  
  - Hapus konten yang melanggar  

---

## 🔄 Alur Utama
1. Alumni register → akun berstatus `pending` → alumni mendapat pemberitahuan.  
2. Admin membuka dashboard → menu **Verifikasi Alumni** → pilih `Setujui` atau `Tolak`.  
3. Sistem mengirim email (via Mailtrap.io) ke alumni berisi hasil verifikasi.  
4. Jika akun disetujui → alumni bisa login dan akses forum.  
5. Jika akun ditolak → alumni tidak bisa login.  

---

## 🗂 Struktur Database

### Tabel: users
- id (bigint, PK, auto increment)  
- avatar (varchar 255)  
- name (varchar 255)  
- email (varchar 255)  
- email_verified_at (timestamp, nullable)  
- role (enum: admin, alumni, default: alumni)  
- password (varchar 255)  
- remember_token (varchar 100, nullable)  
- created_at (timestamp)  
- updated_at (timestamp)  

### Tabel: alumni_profiles
- id (bigint, PK, auto increment)  
- user_id (bigint, FK → users.id)  
- nama (varchar 255)  
- email (varchar 255)  
- no_hp (varchar 20)  
- angkatan (varchar 50)  
- status (enum: sudah bekerja, belum bekerja)  
- pekerjaan (varchar 255, nullable)  
- foto (varchar 255, nullable)  
- created_at (timestamp)  
- updated_at (timestamp)  

### Tabel: posts
- id (bigint, PK, auto increment)  
- user_id (bigint, FK → users.id)  
- content (text)  
- media_path (varchar 255, nullable)  
- media_type (enum: image, video, nullable)  
- likes_count (int, default 0)  
- comments_count (int, default 0)  
- created_at (timestamp)  
- updated_at (timestamp)  

### Tabel: post_comments
- id (bigint, PK, auto increment)  
- user_id (bigint, FK → users.id)  
- post_id (bigint, FK → posts.id)  
- parent_id (bigint, nullable, self reference)  
- content (text)  
- created_at (timestamp)  
- updated_at (timestamp)  

### Tabel: post_likes
- id (bigint, PK, auto increment)  
- user_id (bigint, FK → users.id)  
- post_id (bigint, FK → posts.id, nullable)  
- comment_id (bigint, FK → post_comments.id, nullable)  
- created_at (timestamp)  
- updated_at (timestamp)  

---

## ⚙️ Instalasi & Setup

1. Clone repository:
   ```bash
   git clone https://github.com/username/forum-alumni.git
   cd forum-alumni
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install && npm run dev
   ```

3. Salin file `.env` dan sesuaikan konfigurasi database:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Migrasi database:
   ```bash
   php artisan migrate
   ```

5. Jalankan server:
   ```bash
   php artisan serve
   ```

6. Akses aplikasi di `http://127.0.0.1:8000`

---

## ✉️ Email Verifikasi
Aplikasi menggunakan **Mailtrap.io** untuk mengirim email verifikasi alumni.  
Pastikan konfigurasi Mailtrap sudah diatur di file `.env`.

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@forumalumni.com"
MAIL_FROM_NAME="Forum Alumni"
```

---

## 📌 Status Project
✅ Authentication dengan verifikasi admin  
✅ Forum posting & komentar  
✅ Like system  
✅ Profil alumni  

🚧 Fitur tambahan bisa dikembangkan lebih lanjut sesuai kebutuhan.
