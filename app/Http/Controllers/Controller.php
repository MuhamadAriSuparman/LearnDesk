<?php

namespace App\Http\Controllers;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

abstract class Controller
{
    // Membaca file Excel/CSV menjadi array baris (baris pertama = judul kolom)
    protected function bacaExcel($file)
    {
        $spreadsheet = IOFactory::load($file->getRealPath());

        return $spreadsheet->getActiveSheet()->toArray(null, true, true, false);
    }

    // Membuat file template Excel (judul kolom + contoh baris) lalu mengunduhnya
    protected function unduhTemplate($namaFile, $baris)
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->fromArray($baris, null, 'A1');

        return response()->streamDownload(function () use ($spreadsheet) {
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
