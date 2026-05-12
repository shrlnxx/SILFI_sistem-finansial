<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SantriTemplateExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function array(): array
    {
        return [
            ['S2026001', 'Ahmad Fulan', 'Mukim', 'Abdi 2', '2026/2027', date('Y-m-d'), 'Syawal', '1447', 'A1', '08123456789', '1']
        ];
    }

    public function headings(): array
    {
        return ['nis', 'nama', 'tipe_santri', 'kategori_piutang', 'angkatan', 'tanggal_masuk', 'bulan_hijri_masuk', 'tahun_hijri_masuk', 'kamar', 'telepon', 'is_psb_lunas'];
    }
}
