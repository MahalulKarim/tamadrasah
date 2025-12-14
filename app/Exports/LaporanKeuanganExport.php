<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanKeuanganExport implements FromCollection, WithHeadings
{
    protected $laporan;

    public function __construct(Collection $laporan)
    {
        $this->laporan = $laporan;
    }

    public function collection()
    {
        return $this->laporan->map(function ($row) {
            return [
                $row->tanggal,
                $row->jenis,
                $row->nama_transaksi,
                $row->penerima,
                $row->nominal,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Jenis',
            'Nama Transaksi',
            'Penerima/Santri',
            'Nominal'
        ];
    }
}
