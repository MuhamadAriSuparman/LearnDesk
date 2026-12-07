<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RekapNilaiExport implements FromCollection, WithHeadings
{
    private $rombel;

    public function __construct($rombel)
    {
        $this->rombel = $rombel;
    }

    // Mengambil data rekap dari database untuk rombel yang dipilih
    public function collection(): Collection
    {
        $no = 0;

        return $this->rombel->rekap()->map(function ($baris) use (&$no) {
            $no++;

            return [
                $no,
                $baris['nama'],
                $baris['nis'],
                $baris['kuis'],
                // Dijadikan teks supaya angka 0 tidak hilang (Excel menganggap 0 kosong)
                $baris['nilai'] === null ? '-' : (string) $baris['nilai'],
                (string) $baris['pelanggaran'],
                $baris['status'],
            ];
        });
    }

    // Judul kolom pada file Excel
    public function headings(): array
    {
        return ['No', 'Nama Murid', 'NIS', 'Kuis', 'Nilai', 'Jumlah Pelanggaran', 'Status'];
    }
}
