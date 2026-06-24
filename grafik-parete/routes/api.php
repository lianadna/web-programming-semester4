<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/stats/dashboard', function (Request $request) {
    // Ambil parameter 'blok' dari URL (misal: ?blok=Blok A)
    $blok = $request->query('blok');

    // Buat base query
    $query = DB::table('warga');

    // Jika ada filter blok dan bukan 'all', filter alamatnya
    if ($blok && $blok !== 'all') {
        $query->where('alamat', 'LIKE', '%' . $blok . '%');
    }

    // 1. Data Ringkasan (Gunakan clone agar query utama tidak terganggu)
    $summary = [
        'total' => (clone $query)->count(),
        'tetap' => (clone $query)->where('status', 'tetap')->count(),
        'kontrak' => (clone $query)->where('status', 'kontrak')->count(),
    ];

    // 2. Data Grafik Batang (Status)
    $statusData = (clone $query)
        ->select('status', DB::raw('count(*) as total'))
        ->groupBy('status')
        ->get();

    // 3. Data Grafik Lingkaran (Demografi)
    $demografi = (clone $query)
        ->selectRaw("
            CASE 
                WHEN TIMESTAMPDIFF(YEAR, tgl_lahir, CURDATE()) < 17 THEN 'Anak'
                WHEN TIMESTAMPDIFF(YEAR, tgl_lahir, CURDATE()) BETWEEN 17 AND 55 THEN 'Produktif'
                ELSE 'Lansia'
            END as kategori,
            COUNT(*) as total
        ")
        ->groupBy('kategori')
        ->get();

    return response()->json([
        'summary' => $summary,
        'status' => $statusData,
        'demografi' => $demografi
    ]);
});