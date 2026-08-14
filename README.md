# Perpustakaan Buku Digital

Aplikasi web **Perpustakaan Buku Digital** yang dibangun menggunakan **CodeIgniter 4**, **PHP**, **MySQL**, dan **Bootstrap 5**.

Aplikasi ini dibuat untuk memenuhi tugas pembuatan aplikasi web menggunakan framework CodeIgniter dengan penerapan fitur CRUD, Session, Searching, dan Pagination.

## 👨‍💻 Developer

**Damar Weldi Alzian**

---

## 📌 Deskripsi Aplikasi

Perpustakaan Buku Digital adalah aplikasi web yang digunakan untuk mengelola data koleksi buku secara digital.

Pengguna dapat melakukan login terlebih dahulu sebelum mengakses sistem. Setelah berhasil login, pengguna dapat menambahkan, melihat, mengubah, mencari, dan menghapus data buku.

Aplikasi juga mendukung upload file buku dalam format PDF sehingga buku dapat dibaca langsung melalui aplikasi.

---

## ✨ Fitur Aplikasi

### 🔐 Login dan Session

* Login menggunakan username dan password
* Password menggunakan hashing
* Session untuk autentikasi pengguna
* Halaman buku hanya dapat diakses setelah login
* Logout dari aplikasi

### 📚 CRUD Buku

* Create — Menambahkan data buku
* Read — Menampilkan daftar buku
* Update — Mengubah data buku
* Delete — Menghapus data buku

### 🔎 Searching

Pengguna dapat mencari buku berdasarkan:

* Judul buku
* Nama penulis
* Penerbit
* Kategori

### 📄 Pagination

Data buku ditampilkan menggunakan pagination agar data lebih rapi dan mudah dibaca.

### 📑 Upload Buku PDF

Aplikasi mendukung:

* Upload file buku dengan format PDF
* Mengganti file PDF ketika melakukan update buku
* Menghapus file PDF ketika data buku dihapus
* Membaca file PDF langsung dari aplikasi

### 🔔 SweetAlert2

Aplikasi menggunakan SweetAlert2 untuk:

* Konfirmasi sebelum menghapus buku
* Notifikasi buku berhasil ditambahkan
* Notifikasi buku berhasil diperbarui
* Notifikasi buku berhasil dihapus
* Menampilkan pesan error

---

## 🛠️ Teknologi yang Digunakan

* PHP
* CodeIgniter 4
* MySQL
* Bootstrap 5
* SweetAlert2
* HTML
* CSS
* JavaScript

---

## 📁 Struktur Project

```text
perpustakaan-buku-digital/
│
├── app/
│   ├── Config/
│   ├── Controllers/
│   │   ├── Auth.php
│   │   ├── Buku.php
│   │   └── Dashboard.php
│   │
│   ├── Models/
│   │   ├── BukuModel.php
│   │   └── UserModel.php
│   │
│   └── Views/
│       ├── auth/
│       ├── buku/
│       ├── dashboard/
│       └── layouts/
│
├── database/
│   └── perpustakaan_digital.sql
│
├── public/
│   └── uploads/
│       └── buku/
│
├── writable/
├── composer.json
├── spark
└── README.md
```

---

# ⚙️ Cara Instalasi

## 1. Clone Repository

```bash
git clone URL_REPOSITORY_GITHUB_KAMU
```

Masuk ke folder project:

```bash
cd perpustakaan-buku-digital
```

---

## 2. Install Dependency

Pastikan Composer sudah terinstall.

Jalankan:

```bash
composer install
```

---

## 3. Konfigurasi Environment

Salin file `env` menjadi `.env`.

```bash
copy env .env
```

Kemudian buka file `.env` dan ubah konfigurasi berikut:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost/perpustakaan-buku-digital/public/'

database.default.hostname = localhost
database.default.database = perpustakaan_digital
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

> Sesuaikan username dan password database MySQL dengan konfigurasi komputer masing-masing.

---

## 4. Import Database

Buka phpMyAdmin.

Buat atau import database menggunakan file:

```text
database/perpustakaan_digital.sql
```

Database yang digunakan:

```text
perpustakaan_digital
```

Database akan membuat tabel:

```text
users
buku
```

Database juga sudah memiliki contoh data buku.

---

## 5. Jalankan Aplikasi

Jalankan:

```bash
php spark serve
```

Kemudian buka browser:

```text
http://localhost:8080
```

Atau jika menggunakan Apache/Nginx dari Laragon:

```text
http://localhost/perpustakaan-buku-digital/public/
```

---

# 🔑 Login Default

Gunakan akun berikut:

| Username | Password |
| -------- | -------- |
| admin    | password |

---

# 📊 Fitur yang Memenuhi Ketentuan Tugas

| No | Ketentuan  | Implementasi           |
| -- | ---------- | ---------------------- |
| 1  | Create     | Menambahkan buku       |
| 2  | Read       | Menampilkan data buku  |
| 3  | Update     | Mengubah data buku     |
| 4  | Delete     | Menghapus data buku    |
| 5  | Session    | Login dan Logout       |
| 6  | Searching  | Pencarian buku         |
| 7  | Pagination | Pembagian halaman data |

---

# 📸 Tampilan Aplikasi

Beberapa halaman utama aplikasi:

* Halaman Login
* Dashboard
* Data Buku
* Tambah Buku
* Edit Buku
* Upload PDF
* Baca PDF
* Notifikasi SweetAlert2

---

## 👨‍💻 Developer

**Damar Weldi Alzian**

© 2026 Perpustakaan Buku Digital | Developed by Damar Weldi Alzian
