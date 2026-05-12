# Implementasi Alur Jurnal Akuntansi Baru

Sesuai dengan simulasi alur jurnal yang diminta, kita akan merombak logika pencatatan *double-entry* dan mutasi saldo di dalam sistem agar berjalan tepat seperti skenario berikut:

## Skenario Logika Akuntansi
1. **Pemasukan:** 
   - Jurnal: *Debit (Kas)* pada *Kredit (Pendapatan)*.
   - Saldo Kas bertambah, Saldo Pendapatan bertambah.
   - *(Perubahan: Uang tidak lagi otomatis masuk ke saldo Bidang di tahap ini).*
2. **Pemindahan ke Bidang (Top Up / Alokasi):**
   - Jurnal: *Debit (Pendapatan)* pada *Kredit (Alokasi Bidang)*.
   - Saldo Pendapatan berkurang, Saldo Bidang bertambah, Saldo Kas tetap.
3. **Pengeluaran Bidang (Belanja):**
   - Jurnal: *Debit (Beban/Pengeluaran Bidang)* pada *Kredit (Kas)*.
   - Saldo Bidang berkurang, Saldo Kas berkurang.

---

> [!WARNING] 
> **PERUBAHAN BESAR (BREAKING CHANGES)**
> 1. Saldo akun **Pendapatan** dan **Beban** di database (tabel `coas`) mulai sekarang akan **dilacak (ditambah/dikurangi)** setiap ada transaksi, agar bisa digunakan sebagai sumber dana saat Top Up Bidang.
> 2. Pemasukan tagihan/penjualan **tidak lagi otomatis mengisi saldo Bidang** secara langsung di awal. Harus melalui fitur "Distribusi" atau "Top Up Bidang" (memotong dari akun Pendapatan).

## Proposed Changes

### 1. Pelacakan Saldo Akun Pendapatan & Beban
#### [MODIFY] `app/Http/Controllers/IncomeController.php`
- Menambahkan logika `increment('saldo')` untuk Akun Pendapatan setiap kali ada Pemasukan Bebas.

#### [MODIFY] `app/Services/PaymentService.php`
- Menghapus logika yang otomatis menambah saldo Bidang di awal (baris `if ($bidang) { $bidang->increment('saldo', $subtotal); ... }`). Pemasukan murni hanya menambah Kas dan Pendapatan.
- Menambahkan `increment('saldo')` untuk Akun Pendapatan saat pembayaran, dan `decrement('saldo')` saat pembayaran dihapus.

#### [MODIFY] `app/Services/SaleService.php`
- Menghapus logika yang otomatis menambah saldo Bidang di awal.
- Menambahkan `increment('saldo')` untuk Akun Pendapatan saat ada penjualan.

#### [MODIFY] `app/Services/ExpenseService.php`
- Menambahkan `increment('saldo')` untuk Akun Beban setiap kali ada pengeluaran.

---

### 2. Penyesuaian Fitur Distribusi & Topup (Alokasi)
#### [MODIFY] `app/Services/DistributionService.php`
- **Manual Distribute:** Jika `sourceCoa` adalah akun Pendapatan (INCOME), jurnalnya adalah: **Debit: Pendapatan** (mengurangi pendapatan) dan **Kredit: Alokasi Bidang** (atau akun in_coa_id Bidang). 
- Saldo akun Pendapatan akan di-`decrement`, sedangkan saldo Bidang di-`increment`. Saldo Kas tidak tersentuh.

#### [MODIFY] `resources/views/keuangan_bidang/show.blade.php`
- Menampilkan kembali **Akun Pendapatan** pada dropdown "Sumber Dana" di modal Topup Bidang, agar admin bisa mentransfer dari Pendapatan ke Bidang.

---

### 3. Sinkronisasi Saldo Historis
#### [NEW] `scratch/sync_saldo.php` (Skrip Internal)
- Setelah semua logika diubah, saya akan menjalankan sebuah skrip *satu kali (one-time)* untuk **menghitung ulang** seluruh saldo Akun Pendapatan dan Akun Beban berdasarkan total nilai di Buku Jurnal Umum, agar saldo saat ini benar-benar akurat sebelum digunakan untuk Top Up.

## User Review Required
Apakah Anda setuju dengan penghapusan "Top Up Otomatis" di awal saat ada pembayaran santri/penjualan? Artinya, admin/bendahara harus memindahkan dana secara manual dari *Pendapatan* ke *Bidang* lewat menu "Topup Bidang" atau lewat sistem "Auto-Distribusi", sesuai dengan alur nomor 2 yang Anda buat. Jika setuju, silakan *Approve* (Setujui) rencana ini.
