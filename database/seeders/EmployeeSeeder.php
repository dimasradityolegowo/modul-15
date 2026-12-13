<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Employee;
use App\Models\Position;


class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'Dimas',
                'lastname' => 'Radityo',
                'email' => 'dimaslegowo5717@gmail.com',
                'age' => 20,
                'position_id' => 1
            ],
            [
                'firstname' => 'Random',
                'lastname' => 'Person1',
                'email' => 'RandomPerson1@gmail.com',
                'age' => 25,
                'position_id' => 2
            ],
            [
                'firstname' => 'Random',
                'lastname' => 'Person2',
                'email' => 'RandomPerson2@gmail.com',
                'age' => 23,
                'position_id' => 3
            ],
        ]);
        Employee::factory()
        ->count(200)
        ->recycle(Position::all())
        ->create();
    }
}
