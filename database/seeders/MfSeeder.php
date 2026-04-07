<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mfs = ['HONDA', 'TOYOTA', 'MITSUBISHI', 'BMW', 'VINFAST', 'SUZUKI'];
        foreach ($mfs as $mf) {
            DB::table('mfs')->insert([
                'mf_name' => $mf,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
