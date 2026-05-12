<?php
 
namespace App\Exports;
 
use App\Models\SaleItem;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\FromCollection;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
 
class SaleExport implements WithMultipleSheets
{
    use Exportable;
 
    protected $filters;
 
    public function __construct($filters)
    {
        $this->filters = $filters;
    }
 
    public function sheets(): array
    {
        return [
            new SaleDetailedSheet($this->filters),
            new SaleSummarySheet($this->filters),
        ];
    }
}
 
class SaleDetailedSheet implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle, WithColumnFormatting
{
    protected $filters;
 
    public function __construct($filters)
    {
        $this->filters = $filters;
    }
 
    public function query()
    {
        return SaleItem::with(['sale.user', 'product'])
            ->whereHas('sale', function($q) {
                if (!empty($this->filters['tanggal_dari'])) {
                    $q->whereDate('tanggal', '>=', $this->filters['tanggal_dari']);
                }
                if (!empty($this->filters['tanggal_sampai'])) {
                    $q->whereDate('tanggal', '<=', $this->filters['tanggal_sampai']);
                }
            })
            ->latest('id');
    }
 
    public function title(): string
    {
        return 'Detail Penjualan';
    }
 
    public function headings(): array
    {
        return [
            ['PONDOK PESANTREN SALAFIYAH SHIROTHUL FUQOHA SEPANJANG GONDANGLEGI'],
            ['LAPORAN DETAIL PENJUALAN BARANG (ITEMIZED)'],
            [''],
            [
                'ID Item',
                'ID Transaksi',
                'Tanggal',
                'Kasir',
                'Produk',
                'Qty',
                'Harga Satuan',
                'Subtotal',
            ]
        ];
    }
 
    public function map($item): array
    {
        return [
            $item->id,
            $item->sale_id,
            \Carbon\Carbon::parse($item->sale?->tanggal)->format('d/m/Y'),
            $item->sale?->user?->name ?? '-',
            $item->product?->nama ?? 'Unknown',
            $item->qty,
            $item->price,
            $item->subtotal,
        ];
    }
 
    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
 
        return [
            1 => ['font' => ['bold' => true, 'size' => 14], 'alignment' => ['horizontal' => 'center']],
            2 => ['font' => ['bold' => true, 'size' => 12], 'alignment' => ['horizontal' => 'center']],
            4 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '475569']
                ],
                'alignment' => ['horizontal' => 'center']
            ],
        ];
    }
 
    public function columnFormats(): array
    {
        return [
            'G' => '#,##0',
            'H' => '#,##0',
        ];
    }
}
 
class SaleSummarySheet implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize, WithTitle, WithColumnFormatting
{
    protected $filters;
 
    public function __construct($filters)
    {
        $this->filters = $filters;
    }
 
    public function collection()
    {
        $summaries = SaleItem::select('product_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_amount'))
            ->whereHas('sale', function($q) {
                if (!empty($this->filters['tanggal_dari'])) {
                    $q->whereDate('tanggal', '>=', $this->filters['tanggal_dari']);
                }
                if (!empty($this->filters['tanggal_sampai'])) {
                    $q->whereDate('tanggal', '<=', $this->filters['tanggal_sampai']);
                }
            })
            ->with('product')
            ->groupBy('product_id')
            ->get();
 
        $data = $summaries->map(function($item) {
            return [
                'nama' => $item->product?->nama ?? 'Unknown',
                'qty'  => $item->total_qty,
                'total'=> $item->total_amount,
            ];
        });
 
        $grandTotal = $summaries->sum('total_amount');
 
        // Add grand total row
        $data->push([
            'nama' => '',
            'qty'  => '',
            'total'=> '',
        ]);
        $data->push([
            'nama' => 'GRAND TOTAL AKUMULASI',
            'qty'  => $summaries->sum('total_qty'),
            'total'=> $grandTotal,
        ]);
 
        return $data;
    }
 
    public function title(): string
    {
        return 'Ringkasan Penjualan';
    }
 
    public function headings(): array
    {
        return [
            ['PONDOK PESANTREN SALAFIYAH SHIROTHUL FUQOHA SEPANJANG GONDANGLEGI'],
            ['LAPORAN RINGKASAN PENJUALAN PER ITEM'],
            [''],
            [
                'Produk',
                'Total Qty Terjual',
                'Total Pendapatan (Uang)',
            ]
        ];
    }
 
    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:C1');
        $sheet->mergeCells('A2:C2');
 
        $lastRow = $sheet->getHighestRow();
 
        return [
            1 => ['font' => ['bold' => true, 'size' => 14], 'alignment' => ['horizontal' => 'center']],
            2 => ['font' => ['bold' => true, 'size' => 12], 'alignment' => ['horizontal' => 'center']],
            4 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '475569']
                ],
                'alignment' => ['horizontal' => 'center']
            ],
            $lastRow => ['font' => ['bold' => true]],
        ];
    }
 
    public function columnFormats(): array
    {
        return [
            'C' => '#,##0',
        ];
    }
}
