<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BiodataExport;

class BiodataController extends Controller
{
    private function getBiodataData()
    {
        return [
            'name' => 'Yulian Adiprana',
            'nim' => 'J0403241087',
            'gender' => 'Perempuan',
            'pob' => 'Kuningan',
            'dob' => '14 Juli 2006',
            'email' => 'yulianadiprana@apps.ipb.ac.id',
            'phone' => '085782258246',
            'prodi' => 'Teknologi Rekayasa Perangkat Lunak A1'
        ];
    }

    public function index()
    {
        return view('beranda');
    }

    public function downloadPdf()
    {
        $data = $this->getBiodataData();
        
        $pdf = Pdf::loadView('pdf_biodata', compact('data'));
        
        return $pdf->stream('Biodata_Diri.pdf');
    }

    public function downloadExcel()
    {
        return Excel::download(new BiodataExport($this->getBiodataData()), 'Excel_Biodata.xlsx');
    }
}