<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Seminar',
                'description' => 'Kegiatan seminar dan diskusi',
                'is_active' => true,
            ],
            [
                'name' => 'Workshop',
                'description' => 'Kegiatan pelatihan dan praktik',
                'is_active' => true,
            ],
            [
                'name' => 'Kompetisi',
                'description' => 'Perlombaan dan kompetisi',
                'is_active' => true,
            ],
            [
                'name' => 'Webinar',
                'description' => 'Seminar yang dilaksanakan secara online',
                'is_active' => true,
            ],
            [
                'name' => 'Organisasi',
                'description' => 'Kegiatan organisasi dan kepanitiaan',
                'is_active' => true,
            ],
            [
                'name' => 'Pengabdian',
                'description' => 'Kegiatan sosial dan pengabdian masyarakat',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['name' => $category['name']],
                $category
            );
        }
    }
}