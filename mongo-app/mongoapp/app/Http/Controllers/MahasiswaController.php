<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MahasiswaController extends Controller
{
    public function index() {
        return response()->json(Mahasiswa::all());
    }

    public function show($id) {
        return response()->json(Mahasiswa::findOrFail($id));
    }

    public function store(Request $request) {
        return response()->json(Mahasiswa::create($request->all()));
    }

    public function update(Request $request, $id) {
        $m = Mahasiswa::findOrFail($id);
        $m->update($request->all());
        return response()->json($m);
    }

    public function destroy($id) {
        Mahasiswa::destroy($id);
        return response()->json(['message' => 'success']);
    }

    // EXPORT PDF TANPA BLADE
    public function export_pdf() {
        $mahasiswa = Mahasiswa::all();
        
        // Susun HTML langsung di variabel
        $html = '
        <h2 style="text-align:center">Data Mahasiswa</h2>
        <table border="1" cellspacing="0" cellpadding="8" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>L/P</th>
                    <th>Usia</th>
                    <th>Prodi</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($mahasiswa as $m) {
            $html .= '
                <tr>
                    <td>' . $m->nim . '</td>
                    <td>' . $m->nama . '</td>
                    <td>' . $m->jenis_kelamin . '</td>
                    <td>' . $m->usia . '</td>
                    <td>' . $m->prodi . '</td>
                </tr>';
        }

        $html .= '</tbody></table>';

        // Load string HTML ke DomPDF
        $pdf = Pdf::loadHTML($html);
        return $pdf->download('data-mahasiswa.pdf');
    }

    // EXPORT EXCEL
    public function export_excel() {
        $mahasiswa = Mahasiswa::all();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Kolom Header
        $sheet->setCellValue('A1', 'NIM')->setCellValue('B1', 'Nama')
              ->setCellValue('C1', 'Jenis Kelamin')->setCellValue('D1', 'Usia')
              ->setCellValue('E1', 'Prodi');

        $row = 2;
        foreach ($mahasiswa as $m) {
            $sheet->setCellValue('A' . $row, $m->nim);
            $sheet->setCellValue('B' . $row, $m->nama);
            $sheet->setCellValue('C' . $row, $m->jenis_kelamin);
            $sheet->setCellValue('D' . $row, $m->usia);
            $sheet->setCellValue('E' . $row, $m->prodi);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="data-mahasiswa.xlsx"');
        $writer->save('php://output');
        exit;
    }
}