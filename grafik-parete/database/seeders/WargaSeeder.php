<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class WargaSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 50; $i++) {
            $userId = DB::table('users')->insertGetId([
                'name' => 'Warga ' . $i,
                'email' => "warga$i@parete.com",
                'password' => bcrypt('password'),
            ]);

            DB::table('warga')->insert([
                'user_id' => $userId,
                'alamat' => 'Blok ' . collect(['A', 'B', 'C'])->random(),
                'no_rumah' => rand(1, 50),
                'no_telepon' => '0812' . rand(1000, 9999),
                'tgl_lahir' => now()->subYears(rand(5, 70))->format('Y-m-d'),
                'status' => collect(['tetap', 'kontrak'])->random(),
            ]);
        }
    }
}