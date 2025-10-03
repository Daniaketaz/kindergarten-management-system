<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Bus;
use App\Models\BusStop;
use App\Models\BusSupervisor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {  $this->call([RoleSeeder::class ,
        UserSeeder::class]);
        User::factory(10)->create();


        $this->call( [

         
          SuperTeacherSeeder::class,
          ClasssSeeder::class,
          ClassNumberSeeder::class,
          SchedualSeeder::class, ]);




        $this->call([
            TypeSeeder::class,
            TeacherSeeder::class,
            SubjectSeeder::class,
            TracherSubjectSeeder::class,
            DaysOfWeekSeeder::class,
            LessonSeeder::class,
            TokenSeeder::class,
            ExamScheduleSeeder::class,
            ExamSubjecrSeeder::class
        ]);
        Bus::factory(3)->create();
        BusStop::factory(8)->create();
        Student::factory(10)->create();
        BusSupervisor::factory(5)->create();

    }
}
