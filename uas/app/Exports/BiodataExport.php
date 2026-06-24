<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class BiodataExport implements FromArray, WithStyles, WithColumnWidths, WithDrawings
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        return [
            ['Biodata Diri'],
            [],
            [],
            [],
            ['', '', '', 'Name', $this->data['name']],
            ['', '', '', 'NIM', $this->data['nim']],
            ['', '', '', 'Jenis Kelamin', $this->data['gender']],
            ['', '', '', 'Tempat Lahir', $this->data['pob']],
            ['', '', '', 'Tanggal Lahir', $this->data['dob']],
            ['', '', '', 'Email', $this->data['email']],
            ['', '', '', 'Telepon', $this->data['phone']],
            ['', '', '', 'Program Studi', $this->data['prodi']],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 3,
            'B' => 28,
            'C' => 5,
            'D' => 15,
            'E' => 45,
        ];
    }

    public function drawings()
    {
        $drawing = new Drawing();
        $drawing->setName('Foto Biodata');
        $drawing->setDescription('Foto');

        $path = public_path('img/foto.jpeg');
        if (!file_exists($path)) {
            $path = public_path('img/foto.jpg'); 
        }

        $drawing->setPath($path);
        $drawing->setHeight(265);
        $drawing->setCoordinates('B5');

        return $drawing;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:E1');
        $sheet->getRowDimension(1)->setRowHeight(45);

        for ($row = 5; $row <= 12; $row++) {
            $sheet->getRowDimension($row)->setRowHeight(28);
        }

        return [
            1 => [
                'font' => ['bold' => true, 'size' => 19, 'color' => ['rgb' => '000000']],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ],
            'D5:D12' => [
                'font' => ['bold' => true, 'color' => ['rgb' => '555555'], 'size' => 11],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER]
            ],
            'E5:E12' => [
                'font' => ['size' => 13, 'color' => ['rgb' => '000000']],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER]
            ],
        ];
    }
}