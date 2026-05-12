<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\BidangFinanceController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CoaController;
use App\Http\Controllers\BidangController;
use App\Http\Controllers\DistributionRuleController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PriceMasterController;

// ─── Public routes ───────────────────────────────────────────────────────────
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Authenticated routes ─────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

    // ── Pembayaran (Admin, Bendahara, Kasir) ─────────────────────────────────
    Route::middleware('role:admin,bendahara,kasir')->group(function () {
        Route::get('/pembayaran', [PaymentController::class, 'index'])->name('pembayaran.index');
        Route::get('/pembayaran/create', [PaymentController::class, 'create'])->name('pembayaran.create');
        Route::post('/pembayaran', [PaymentController::class, 'store'])->name('pembayaran.store');
        Route::get('/pembayaran/{id}', [PaymentController::class, 'show'])->name('pembayaran.show');
        Route::delete('/pembayaran/{id}', [PaymentController::class, 'destroy'])->name('pembayaran.destroy');
        Route::get('/pembayaran/{id}/nota', [PaymentController::class, 'nota'])->name('pembayaran.nota');
        Route::get('/pembayaran/{id}/kwitansi', [PaymentController::class, 'kwitansi'])->name('pembayaran.kwitansi');
        Route::get('/api/santri/search', [PaymentController::class, 'searchSantri'])->name('santri.search');
        Route::get('/api/bidang/{id}/coa', [PaymentController::class, 'getBidangCoa'])->name('api.bidang.coa');
        Route::post('/pembayaran/reset', [PaymentController::class, 'reset'])->middleware('role:admin')->name('pembayaran.reset');
    });

    // ── Penjualan (Admin, Bendahara, Kasir) ──────────────────────────────────
    Route::middleware('role:admin,bendahara,kasir')->group(function () {
        Route::get('/penjualan', [SaleController::class, 'index'])->name('penjualan.index');
        Route::get('/penjualan/create', [SaleController::class, 'create'])->name('penjualan.create');
        Route::post('/penjualan', [SaleController::class, 'store'])->name('penjualan.store');
        Route::get('/penjualan/{id}', [SaleController::class, 'show'])->name('penjualan.show');
    });

    // ── Pemasukan (Admin, Bendahara) ─────────────────────────────────────────
    Route::middleware('role:admin,bendahara')->group(function () {
        Route::get('/pemasukan', [IncomeController::class, 'index'])->name('pemasukan.index');
        Route::get('/pemasukan/create', [IncomeController::class, 'create'])->name('pemasukan.create');
        Route::post('/pemasukan', [IncomeController::class, 'store'])->name('pemasukan.store');
    });

    // ── Pengeluaran (Admin, Bendahara, Kepala Bidang) ────────────────────────
    Route::middleware('role:admin,bendahara,kepala_bidang')->group(function () {
        Route::get('/pengeluaran', [ExpenseController::class, 'index'])->name('pengeluaran.index');
        Route::get('/pengeluaran/create', [ExpenseController::class, 'create'])->name('pengeluaran.create');
        Route::post('/pengeluaran', [ExpenseController::class, 'store'])->name('pengeluaran.store');
        Route::get('/pengeluaran/{id}', [ExpenseController::class, 'show'])->name('pengeluaran.show');
    });

    // ── Distribusi (Admin, Bendahara) ────────────────────────────────────────
    Route::middleware('role:admin,bendahara')->group(function () {
        Route::get('/distribusi', [DistributionController::class, 'index'])->name('distribusi.index');
        Route::post('/distribusi/auto/{payment_id}', [DistributionController::class, 'autoDistribute'])->name('distribusi.auto');
        Route::get('/distribusi/manual', [DistributionController::class, 'manual'])->name('distribusi.manual');
        Route::post('/distribusi/manual', [DistributionController::class, 'storeManual'])->name('distribusi.manual.store');
    });

    // ── Keuangan Bidang (Admin, Bendahara, Kepala Bidang) ────────────────────
    Route::middleware('role:admin,bendahara,kepala_bidang')->group(function () {
        Route::get('/keuangan-bidang', [BidangFinanceController::class, 'index'])->name('keuangan_bidang.index');
        Route::get('/keuangan-bidang/{id}', [BidangFinanceController::class, 'show'])->name('keuangan_bidang.show');
        Route::get('/keuangan-bidang/{id}/rab', [BidangFinanceController::class, 'rab'])->name('keuangan_bidang.rab');
        Route::post('/keuangan-bidang/{id}/rab', [BidangFinanceController::class, 'storeRab'])->name('keuangan_bidang.rab.store');
        Route::post('/keuangan-bidang/{id}/topup', [BidangFinanceController::class, 'topup'])->name('keuangan_bidang.topup');
    });

    // ── Jurnal Umum (Admin, Bendahara) ───────────────────────────────────────
    Route::middleware('role:admin,bendahara')->group(function () {
        Route::get('/jurnal', [JournalController::class, 'index'])->name('jurnal.index');
    });

    // ── Laporan (Admin, Bendahara) ───────────────────────────────────────────
    Route::middleware('role:admin,bendahara')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/pembayaran', [ReportController::class, 'payment'])->name('pembayaran');
        Route::get('/penjualan', [ReportController::class, 'sale'])->name('sale');
        Route::get('/pemasukan', [ReportController::class, 'income'])->name('pemasukan');
        Route::get('/pengeluaran', [ReportController::class, 'expense'])->name('pengeluaran');
        Route::get('/distribusi', [ReportController::class, 'distribution'])->name('distribusi');
        Route::get('/pengeluaran-bidang', [ReportController::class, 'bidangExpense'])->name('pengeluaran_bidang');
        Route::get('/saldo-bidang', [ReportController::class, 'bidangBalance'])->name('saldo_bidang');
        Route::get('/jurnal', [ReportController::class, 'journal'])->name('jurnal');
        Route::get('/tunggakan', [ReportController::class, 'tunggakan'])->name('tunggakan');
    });

    // ── Master COA (Admin only) ───────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::resource('coa', CoaController::class)->names([
            'index'   => 'coa.index',
            'create'  => 'coa.create',
            'store'   => 'coa.store',
            'show'    => 'coa.show',
            'edit'    => 'coa.edit',
            'update'  => 'coa.update',
            'destroy' => 'coa.destroy',
        ]);

        Route::resource('bidang', BidangController::class)->names([
            'index'   => 'bidang.index',
            'create'  => 'bidang.create',
            'store'   => 'bidang.store',
            'show'    => 'bidang.show',
            'edit'    => 'bidang.edit',
            'update'  => 'bidang.update',
            'destroy' => 'bidang.destroy',
        ]);

        Route::resource('rule-distribusi', DistributionRuleController::class)->names([
            'index'   => 'rule_distribusi.index',
            'create'  => 'rule_distribusi.create',
            'store'   => 'rule_distribusi.store',
            'show'    => 'rule_distribusi.show',
            'edit'    => 'rule_distribusi.edit',
            'update'  => 'rule_distribusi.update',
            'destroy' => 'rule_distribusi.destroy',
        ]);

        Route::resource('users', UserController::class)->names([
            'index'   => 'users.index',
            'create'  => 'users.create',
            'store'   => 'users.store',
            'show'    => 'users.show',
            'edit'    => 'users.edit',
            'update'  => 'users.update',
            'destroy' => 'users.destroy',
        ]);

        Route::resource('tahun-ajaran', TahunAjaranController::class)->names([
            'index'   => 'tahun_ajaran.index',
            'create'  => 'tahun_ajaran.create',
            'store'   => 'tahun_ajaran.store',
            'show'    => 'tahun_ajaran.show',
            'edit'    => 'tahun_ajaran.edit',
            'update'  => 'tahun_ajaran.update',
            'destroy' => 'tahun_ajaran.destroy',
        ]);
        Route::post('/tahun-ajaran/{id}/set-aktif', [TahunAjaranController::class, 'setAktif'])->name('tahun_ajaran.set_aktif');

        // Master Harga
        Route::get('/master-harga', [PriceMasterController::class, 'index'])->name('pengaturan.prices.index');
        Route::post('/master-harga', [PriceMasterController::class, 'update'])->name('pengaturan.prices.update');
        Route::post('/master-harga/category', [PriceMasterController::class, 'storeCategory'])->name('pengaturan.prices.store_category');
        Route::post('/master-harga/type', [PriceMasterController::class, 'storePaymentType'])->name('pengaturan.prices.store_type');
    });

    // ── Santri (Admin, Bendahara) ─────────────────────────────────────────────
    Route::middleware('role:admin,bendahara')->group(function () {
        Route::post('santri/import', [SantriController::class, 'import'])->name('santri.import');
        Route::get('santri/template', [SantriController::class, 'downloadTemplate'])->name('santri.import.template');
        Route::resource('santri', SantriController::class)->names([
            'index'   => 'santri.index',
            'create'  => 'santri.create',
            'store'   => 'santri.store',
            'show'    => 'santri.show',
            'edit'    => 'santri.edit',
            'update'  => 'santri.update',
            'destroy' => 'santri.destroy',
        ]);
    });

    // ── Produk (Admin, Bendahara) ─────────────────────────────────────────────
    Route::middleware('role:admin,bendahara')->group(function () {
        Route::resource('produk', ProductController::class)->names([
            'index'   => 'produk.index',
            'create'  => 'produk.create',
            'store'   => 'produk.store',
            'show'    => 'produk.show',
            'edit'    => 'produk.edit',
            'update'  => 'produk.update',
            'destroy' => 'produk.destroy',
        ]);
    });
});
