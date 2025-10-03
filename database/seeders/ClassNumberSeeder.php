<?php

namespace Database\Seeders;

use App\Models\class_number;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassNumberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//'id'=>1 ,
//'id'=>2,
//'id'=>3 ,
        class_number::create(['ClassNumber'=>1,'classs_id'=>1]);
        class_number::create(['ClassNumber'=>1,'classs_id'=>2]);
        class_number::create(['ClassNumber'=>2,'classs_id'=>1]);
    }
}
