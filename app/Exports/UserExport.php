<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UserExport implements FromCollection, WithHeadings, WithStyles
{
    private $users;

    public function __construct($users)
    {
        $this->users = $users;
    }

    public function collection(): Collection
    {
        $no = 0;

        return $this->users->map(function ($user) use (&$no) {
            $no++;

            return [
                $no,
                $user->name,
                $user->username,
                $user->role,
                $user->created_at ? $user->created_at->format('d-m-Y') : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Username',
            'Role',
            'Tanggal Dibuat',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            'A1:E' . $sheet->getHighestRow() => [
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
