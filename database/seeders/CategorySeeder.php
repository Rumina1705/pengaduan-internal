<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Pelanggaran Peraturan Kantor',
            'Penyalahgunaan Wewenang',
            'Diskriminasi atau Perlakuan Tidak Adil',
            'Konflik Antarpegawai',
            'Masalah Fasilitas Kantor',
            'Penyalahgunaan Data atau Informasi',
            'Lainnya',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'description' => null,
            ]);
        }
    }
}