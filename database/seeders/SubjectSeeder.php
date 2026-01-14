<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Subject::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $subjects = [
            ['name' => 'Matematika', 'hours_per_week' => 6],
            ['name' => 'Bahasa Indonesia', 'hours_per_week' => 5],
            ['name' => 'Bahasa Inggris', 'hours_per_week' => 4],
            ['name' => 'Pendidikan Pancasila & Kewarganegaraan', 'hours_per_week' => 3],
            ['name' => 'Ilmu Pengetahuan Alam', 'hours_per_week' => 4],
            ['name' => 'Ilmu Pengetahuan Sosial', 'hours_per_week' => 3],
            ['name' => 'Informatika', 'hours_per_week' => 3],
            ['name' => 'Seni Budaya', 'hours_per_week' => 2],
            ['name' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan', 'hours_per_week' => 2],
        ];

        foreach ($subjects as $subject) {
            Subject::create($subject);
        }
    }
}
