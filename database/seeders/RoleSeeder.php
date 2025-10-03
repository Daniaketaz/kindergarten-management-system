<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        'id'=>1'id'=>2,
//'id'=>3 ,
//'id'=>4,
//'id'=>5 ,
        Role::create(['Type'=>'SuperTeacher']);
        Role::create(['Type'=>'Teacher']);
        Role::create(['Type'=>'Student']);
        Role::create(['Type'=>'Principal']);
        Role::create(['Type'=>'Bus_Supervisor']);
    }
}
