<?php

namespace Database\Seeders;

use App\Models\Schedual;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SchedualSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        'id'=>1,
//'id'=>2,
        Schedual::create(['classNumber_id'=>1]);
        Schedual::create(['classNumber_id'=>2]);
    }
}
