<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapNilaiExport implements FromCollection, WithHeadings, WithStyles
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

    // Memberikan border pada seluruh sel
  public function styles(Worksheet $sheet): array
{
    return [
        'A1:G' . $sheet->getHighestRow() => [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ],
    ];
}
}
