{{-- Partial: Laporan Navigation --}}
<div class="relative">
    <div class="flex items-center gap-2 overflow-x-auto pb-4 scrollbar-hide -mx-2 px-2 sm:mx-0 sm:px-0 sm:flex-wrap sm:pb-0" id="laporan-nav">
        @foreach([
            ['laporan.pembayaran', 'Pembayaran'],
            ['laporan.sale', 'Penjualan'],
            ['laporan.pemasukan', 'Pemasukan'],
            ['laporan.pengeluaran', 'Pengeluaran'],
            ['laporan.distribusi', 'Distribusi'],
            ['laporan.pengeluaran_bidang', 'Pengeluaran Bidang'],
            ['laporan.saldo_bidang', 'Saldo Bidang'],
            ['laporan.jurnal', 'Jurnal'],
            ['laporan.tunggakan', 'Tunggakan Santri'],
        ] as [$route, $label])
        <a href="{{ route($route) }}"
           class="whitespace-nowrap px-4 py-2 text-xs sm:text-sm rounded-xl font-bold transition-all border flex-shrink-0
                  {{ request()->routeIs($route) 
                     ? 'bg-indigo-600 text-white border-indigo-600 shadow-lg shadow-indigo-200' 
                     : 'bg-white text-slate-600 border-slate-200 hover:border-indigo-300 hover:text-indigo-600 hover:bg-indigo-50/50 shadow-sm' }}">
            {{ $label }}
        </a>
        @endforeach
    </div>
</div>

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<script>
    // Auto scroll to active link
    document.addEventListener('DOMContentLoaded', () => {
        const activeLink = document.querySelector('#laporan-nav .bg-indigo-600');
        if (activeLink) {
            activeLink.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    });
</script>
