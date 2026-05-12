<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TunggakanExport implements FromQuery, WithHeadings, WithMapping
{
    protected $query;
    protected $bulan;
    protected $tahun;

    public function __construct($query, $bulan, $tahun)
    {
        $this->query = $query;
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'NIS',
            'Nama Santri',
            'Kamar / Kelas',
            'Bulan Tunggakan',
            'Tahun Tunggakan',
            'Nominal',
            'Status'
        ];
    }

    public function map($santri): array
    {
        return [
            $santri->nis,
            $santri->nama,
            $santri->kamar,
            $this->bulan,
            $this->tahun,
            'Belum Lunas'
        ];
    }
}
