<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacultySeeder extends Seeder
{
    public function run(): void
    {
        $faculties = [
            ['name' => 'Fakultas Hukum', 'code' => 'FH'],
            ['name' => 'Fakultas Ekonomi dan Bisnis', 'code' => 'FEB'],
            ['name' => 'Fakultas Ilmu Administrasi', 'code' => 'FIA'],
            ['name' => 'Fakultas Pertanian', 'code' => 'FP'],
            ['name' => 'Fakultas Peternakan', 'code' => 'FAPET'],
            ['name' => 'Fakultas Perikanan dan Ilmu Kelautan', 'code' => 'FPIK'],
            ['name' => 'Fakultas Kedokteran', 'code' => 'FK'],
            ['name' => 'Fakultas Teknik', 'code' => 'FT'],
            ['name' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam', 'code' => 'FMIPA'],
            ['name' => 'Fakultas Teknologi Pertanian', 'code' => 'FTP'],
            ['name' => 'Fakultas Ilmu Sosial dan Ilmu Politik', 'code' => 'FISIP'],
            ['name' => 'Fakultas Ilmu Budaya', 'code' => 'FIB'],
            ['name' => 'Fakultas Kedokteran Gigi', 'code' => 'FKG'],
            ['name' => 'Fakultas Kedokteran Hewan', 'code' => 'FKH'],
            ['name' => 'Fakultas Ilmu Komputer', 'code' => 'FILKOM'],
            ['name' => 'Fakultas Vokasi', 'code' => 'FV'],
            ['name' => 'Fakultas Ilmu Kesehatan', 'code' => 'FIKES'],
        ];

        foreach ($faculties as $faculty) {
            DB::table('faculties')->updateOrInsert(
                ['code' => $faculty['code']],
                $faculty
            );
        }
    }
}