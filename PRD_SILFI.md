# Product Requirements Document (PRD)
**Project Name:** SILFI (Sistem Informasi Lalu Lintas Finansial Pesantren)
**Version:** 1.0
**Date:** 3 Mei 2026

---

## 1. Pendahuluan
### 1.1 Latar Belakang
Pengelolaan keuangan di Pondok Pesantren seringkali melibatkan banyak sumber pemasukan (SPP/Syahriah, pendaftaran, penjualan seragam, donasi) dan pos pengeluaran yang kompleks (operasional, pembangunan, anggaran antar bidang/departemen). Pencatatan manual atau menggunakan spreadsheet rentan terhadap kesalahan, kehilangan data, dan kesulitan dalam pelacakan jurnal akuntansi.

### 1.2 Tujuan Produk (Objectives)
SILFI dibangun untuk mendigitalisasi dan mengotomatisasi pencatatan lalu lintas finansial di lingkungan pesantren. Tujuan utamanya adalah:
- Menyediakan sistem kasir (Point of Sale) untuk pembayaran santri dan penjualan barang.
- Mengotomatisasi pencatatan akuntansi (*double-entry*) ke dalam Buku Jurnal Umum.
- Mempermudah distribusi dan pelacakan anggaran untuk setiap Bidang (departemen) di dalam pesantren.
- Menyajikan laporan keuangan secara *real-time* yang transparan dan dapat diekspor.

---

## 2. Target Pengguna (User Roles & Personas)
Sistem memiliki kontrol akses berbasis peran (Role-Based Access Control) dengan 4 tipe pengguna:
1. **Administrator (Admin):** Memiliki hak akses penuh ke seluruh sistem, termasuk konfigurasi Master Data, COA, dan pengaturan sistem.
2. **Bendahara:** Mengelola keuangan secara makro, mencatat pemasukan/pengeluaran bebas, melakukan distribusi saldo, dan mengakses semua laporan keuangan.
3. **Kasir:** Bertugas di garis depan untuk melayani pembayaran tagihan santri (Syahriah) dan transaksi penjualan barang (Seragam, Kalender). Akses dibatasi pada menu operasional.
4. **Kepala Bidang:** Mengajukan atau mencatat pengeluaran yang spesifik untuk bidangnya saja, serta memantau saldo dan riwayat transaksi (RAB) bidang yang dipimpinnya.

---

## 3. Ruang Lingkup Fungsional (Functional Requirements)

### 3.1 Modul Dashboard
- Menampilkan metrik utama keuangan (Total Kas, Pemasukan Bulan Ini, Pengeluaran Bulan Ini).
- Menampilkan grafik tren keuangan historis.

### 3.2 Modul Master Data
- **Master COA (Chart of Accounts):** Manajemen kode akun akuntansi (Aset, Kewajiban, Ekuitas, Pendapatan, Beban) yang menjadi tulang punggung jurnal.
- **Master Bidang:** Manajemen departemen/unit yang menerima alokasi dana.
- **Tahun Ajaran:** Manajemen periode akademik aktif.
- **Master Santri:** Pengelolaan data santri termasuk fitur import dari template Excel.
- **Master Harga (Price Master):** Manajemen tarif tagihan (misal: tarif Syahriah, PSB) per kategori santri.
- **Master Produk:** Inventori barang yang dijual (nama barang, harga, stok).
- **Master Pengguna:** Manajemen akun user dan hak akses (Role).

### 3.3 Modul Transaksi Pemasukan
- **Penerimaan Tagihan (Pembayaran):** 
  - Mencatat pembayaran rutin santri (Syahriah, Daftar Ulang, PSB, Ujian).
  - Cetak Nota / Kwitansi pembayaran.
- **Penjualan Barang:** 
  - Sistem kasir untuk penjualan produk fisik (otomatis memotong stok).
- **Pemasukan Bebas:** 
  - Pencatatan penerimaan kas secara manual (misal: donasi, hibah) yang langsung dihubungkan dengan Akun Pendapatan terkait.

### 3.4 Modul Transaksi Pengeluaran & Distribusi
- **Biaya & Pengeluaran (Expense):**
  - Mencatat beban operasional harian.
  - Opsi pengeluaran Umum (pusat) atau pengeluaran spesifik per Bidang.
- **Distribusi Saldo:**
  - Pemindahan dana otomatis (Auto-Distribute) dari kas utama ke kas bidang berdasarkan *Distribution Rules* yang ditetapkan.
  - Distribusi manual antar akun/bidang.
- **Keuangan Bidang:**
  - Fitur bagi Kepala Bidang untuk memantau saldo, mengajukan Top-up, dan membuat Rencana Anggaran Biaya (RAB).

### 3.5 Modul Akuntansi & Pelaporan (Laporan & Audit)
- **Buku Jurnal Umum:** Otomatis mencatat sisi Debit dan Kredit dari setiap transaksi secara *real-time*.
- **Laporan Excel:** Kemampuan mengunduh laporan detail (dengan *filter* rentang tanggal), meliputi:
  - Laporan Pembayaran & Penjualan
  - Laporan Pemasukan & Pengeluaran
  - Laporan Distribusi
  - Laporan Pengeluaran Bidang & Saldo Bidang
  - Laporan Jurnal Umum

---

## 4. Kebutuhan Non-Fungsional (Non-Functional Requirements)

### 4.1 Performa & Keandalan
- **Akurasi Data Mutlak:** Sistem tidak boleh mengalami inkonsistensi saldo antar kas. Jika sebuah transaksi dihapus (void), sistem harus membalik jurnal (reverse) secara otomatis.
- **Waktu Respons:** Halaman transaksi dan kasir harus dimuat dengan cepat karena berhadapan langsung dengan antrean santri/wali santri.
- **Kapasitas Laporan:** Fitur ekspor Excel (Maatwebsite) harus mampu menangani ribuan baris data transaksi satu tahun ajaran tanpa *Time Out*.

### 4.2 Desain UI/UX
- **Estetika Premium:** Menggunakan desain modern, bersih, dengan kombinasi warna (Indigo/Emerald/Slate) dan tipografi modern.
- **Responsif:** Antarmuka harus berfungsi optimal di perangkat Desktop (untuk back-office) maupun Tablet (untuk kasir).
- **Feedback Interaktif:** Sistem memberikan notifikasi visual (Alert/Toaster) ketika transaksi berhasil atau gagal, dan mencegah klik berulang pada tombol *Submit*.

### 4.3 Keamanan
- Menerapkan proteksi CSRF di semua formulir.
- Validasi ketat pada backend (Form Requests) untuk mencegah input data yang tidak wajar (misal: nominal minus).
- Akses ke Laporan dan Master Data dikunci dengan *Role Middleware*.

---

## 5. Arsitektur Teknologi
- **Backend Framework:** Laravel (PHP 8.x)
- **Database:** MySQL / MariaDB (Relational Database untuk menjaga integritas transaksional)
- **Frontend Stack:** Blade Templating Engine, Tailwind CSS (Styling), Alpine.js (Reaktivitas UI ringan)
- **Ekspor Dokumen:** Laravel Excel (Maatwebsite)
- **Deployment Target:** Linux VPS (Ubuntu) / Windows RDP Server. (Mendukung integrasi Laravel Octane untuk performa tingkat lanjut).

---

## 6. Asumsi dan Batasan
- Aplikasi ini beroperasi sebagai sistem berbasis web terpusat yang di-hosting di server sekolah/pesantren atau VPS Cloud.
- Perangkat keras klien minimal membutuhkan browser modern (Chrome, Edge, Firefox, Safari).
- Aplikasi ini *belum* mencakup gateway pembayaran online otomatis (Payment Gateway seperti Midtrans), sehingga semua transaksi dianggap dibayar lunas secara kas/transfer manual yang dikonfirmasi oleh Kasir.

---
*Dokumen ini merupakan kerangka dasar dan dapat berevolusi sesuai dengan penambahan fitur di masa mendatang.*
