<?php

namespace App\Imports;

use App\Models\Santri;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class SantriImport implements ToModel, WithHeadingRow, SkipsEmptyRows, WithValidation
{
    public function model(array $row)
    {
        $nis = trim($row['nis'] ?? '');
        if (empty($nis)) {
            return null;
        }

        $tanggalMasuk = trim($row['tanggal_masuk'] ?? '');
        if (is_numeric($tanggalMasuk)) {
            $tanggalMasuk = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggalMasuk)->format('Y-m-d');
        } elseif (empty($tanggalMasuk)) {
            $tanggalMasuk = date('Y-m-d');
        }

        $data = [
            'nama'              => trim($row['nama'] ?? ''),
            'tipe_santri'       => trim($row['tipe_santri'] ?? 'Mukim'),
            'kategori_piutang'  => trim($row['kategori_piutang'] ?? 'Mukim'),
            'angkatan'          => trim($row['angkatan'] ?? ''),
            'tanggal_masuk'     => $tanggalMasuk,
            'bulan_hijri_masuk' => trim($row['bulan_hijri_masuk'] ?? 'Syawal'),
            'tahun_hijri_masuk' => trim($row['tahun_hijri_masuk'] ?? ''),
            'kamar'             => trim($row['kamar'] ?? null),
            'telepon'           => trim($row['telepon'] ?? null),
            'status'            => 'aktif',
            'is_psb_lunas'      => (trim($row['is_psb_lunas'] ?? '') == '1' || strtolower(trim($row['is_psb_lunas'] ?? '')) == 'ya' || strtolower(trim($row['is_psb_lunas'] ?? '')) == 'yes' || strtolower(trim($row['is_psb_lunas'] ?? '')) == 'true'),
        ];

        return Santri::updateOrCreate(
            ['nis' => $nis],
            $data
        );
    }

    public function rules(): array
    {
        return [
            'nis' => 'required',
            'nama' => 'required',
        ];
    }
}
