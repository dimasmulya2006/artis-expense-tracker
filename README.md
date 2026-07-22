# ARTIS Coffee Shop - Expense Tracker

Aplikasi web pencatatan pengeluaran (expense tracker) sederhana namun lengkap, khusus dibuat untuk "ARTIS" Coffee Shop. Aplikasi ini memudahkan admin dan kasir dalam mencatat setiap pengeluaran operasional kafe harian, serta menyediakan laporan dan grafik ringkasan keuangan.

## 🚀 Fitur Utama
1. **Multi-User (Role Kasir & Admin)** - Sistem login aman dengan hash password.
2. **Dashboard Interaktif** - Menampilkan ringkasan pengeluaran (Harian, Mingguan, Bulanan) beserta grafik *Pie Chart* dan *Line Chart*.
3. **Manajemen Pengeluaran** - Fitur CRUD (Create, Read, Update, Delete) untuk mencatat pengeluaran beserta opsi *upload* bukti nota pembayaran.
4. **Filter & Pencarian Lanjutan** - Filter riwayat pengeluaran berdasarkan rentang tanggal, kategori, maupun kata kunci pencarian.
5. **Cetak & Ekspor Laporan** - Dukungan cetak langsung ke format PDF dan *export* data ke file CSV yang kompatibel dengan Microsoft Excel.

## 🛠️ Teknologi yang Digunakan
- **Frontend**: HTML5, CSS3 (Vanilla), JavaScript (Vanilla), FontAwesome, Chart.js.
- **Backend**: PHP (menggunakan PDO untuk koneksi database).
- **Database**: MySQL.
- **Environment**: Laragon / XAMPP.

---

## 📖 Cara Menjalankan Aplikasi (menggunakan Laragon)

### 1. Persiapan Environment
1. Pastikan Anda telah menginstal **Laragon** (atau XAMPP) di Windows Anda.
2. Buka Laragon dan klik tombol **Start All** (pastikan Apache dan MySQL berjalan).

### 2. Konfigurasi Folder
1. Letakkan seluruh folder proyek ini (misalnya `ARTIS`) ke dalam folder *document root* Laragon Anda. Biasanya lokasinya di `C:\laragon\www\`.
   > *Catatan: Jika Anda menggunakan XAMPP, letakkan di `C:\xampp\htdocs\`.*
2. Struktur folder harus terlihat seperti ini: `C:\laragon\www\ARTIS\index.php`.

### 3. Konfigurasi Database
1. Buka browser dan akses **phpMyAdmin** atau klik tombol **Database** di aplikasi Laragon (biasanya membuka HeidiSQL).
2. Buat sebuah database baru dan beri nama `artis`.
3. Lakukan **Import** pada file `database.sql` yang ada di dalam folder proyek ini. File ini sudah berisi:
   - Struktur tabel `users`, `kategori_pengeluaran`, dan `pengeluaran`.
   - Data akun pengguna (admin & kasir).
   - Data kategori pengeluaran dan *dummy data* transaksi.

### 4. Menjalankan Aplikasi
1. Buka web browser (Chrome, Edge, Firefox, dll).
2. Ketikkan URL berikut di *address bar*:
   `http://localhost/ARTIS/` (sesuaikan tulisan `ARTIS` dengan nama folder Anda).
3. Anda akan melihat halaman Login. Gunakan salah satu kredensial berikut untuk masuk:

   **Akun Admin:**
   - Username: `admin`
   - Password: `password123`

   **Akun Kasir:**
   - Username: `kasir1`
   - Password: `password123`

---

## 📂 Struktur Direktori
```text
ARTIS/
├── assets/
│   ├── css/
│   │   └── style.css          # Desain dan tata letak warna utama
│   └── js/
│       └── main.js            # Interaksi sidebar dan notifikasi
├── uploads/                   # Tempat penyimpanan gambar nota/struk
├── auth.php                   # Skrip proteksi halaman (pengecekan sesi login)
├── config.php                 # Skrip koneksi ke database PDO MySQL
├── dashboard.php              # Halaman beranda setelah login (Grafik & Ringkasan)
├── database.sql               # File SQL untuk membuat tabel beserta data awal
├── expense_form.php           # Form untuk menambah atau mengedit pengeluaran
├── expenses.php               # Halaman tabel daftar riwayat pengeluaran
├── export_csv.php             # Skrip untuk mengunduh laporan format CSV
├── index.php                  # Halaman Login
├── logout.php                 # Skrip untuk mengakhiri sesi (Logout)
├── process_expense.php        # Skrip proses CRUD (Simpan, Edit, Hapus)
└── README.md                  # Dokumentasi proyek ini
```

## 📝 Catatan Khusus
- Folder `uploads/` memerlukan *write permissions* (izin tulis) dari server agar kasir dapat mengunggah gambar bukti nota. Di environment Windows (seperti Laragon), ini umumnya sudah berjalan secara otomatis.
- File PDF dihasilkan menggunakan fitur *Print* bawaan browser (`Ctrl + P` lalu *Save to PDF*). Styling cetak telah disesuaikan di `style.css` agar tabel terlihat rapi tanpa sidebar/tombol saat dicetak.
# artis-expense-tracker
# artis-expense-tracker
