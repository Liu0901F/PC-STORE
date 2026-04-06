<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mf;

class MfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            ['mf_name' => 'HONDA'],
            ['mf_name' => 'TOYOTA'],
            ['mf_name' => 'MITSUBISHI'],
            ['mf_name' => 'BMW'],
            ['mf_name' => 'VINFAST'],
            ['mf_name' => 'SUZUKI'],
        ];

        foreach ($brands as $brand) {
            Mf::create($brand);
        }
    }
}
