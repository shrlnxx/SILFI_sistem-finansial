<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class IncomeExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    use Exportable;

    protected $query;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            ['PONDOK PESANTREN SALAFIYAH SHIROTHUL FUQOHA SEPANJANG GONDANGLEGI'],
            ['LAPORAN PEMASUKAN BEBAS'],
            [''],
            [
                'ID',
                'Tanggal',
                'Sumber',
                'Keterangan',
                'Akun Kas',
                'Akun Pemasukan',
                'Nominal',
            ]
        ];
    }

    public function map($income): array
    {
        return [
            $income->id,
            \Carbon\Carbon::parse($income->tanggal)->format('d/m/Y'),
            ucfirst($income->source),
            $income->keterangan,
            $income->kasCoa?->coa_name ?? '-',
            $income->coa?->coa_name ?? '-',
            $income->nominal,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');

        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => 'center']
            ],
            2 => [
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => 'center']
            ],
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
        ];
    }
}
