<?php

namespace Database\Seeders;

use App\Models\Extracurricular;
use App\Models\Teacher;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExtracurricularSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Extracurricular::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $teacherNames = Teacher::pluck('name')->all();
        if (empty($teacherNames)) {
            $teacherNames = ['Guru Pembina A', 'Guru Pembina B', 'Guru Pembina C'];
        }

        $studentNames = Student::pluck('name')->all();
        if (empty($studentNames)) {
            $studentNames = ['Ketua Siswa A', 'Ketua Siswa B', 'Ketua Siswa C'];
        }

        $locations = [
            'Ruang OSIS', 'Ruang MPK', 'Ruang Aula', 'Lapangan Utama', 'Lapangan Indoor',
            'Ruang Multimedia', 'Lab Komputer 1', 'Lab Komputer 2', 'Ruang Musik',
            'Ruang Bahasa', 'Perpustakaan', 'Ruang Koperasi', 'Ruang Pramuka', 'Ruang PMR',
        ];

        $items = [
            'Majelis Permusyawaratan Kelas (MPK)',
            'Organisasi Siswa Intra Sekolah (OSIS)',
            'Praja Muda Karana (PRAMUKA)',
            'Pasukan Pengibar Bendera (PASKIBRA)',
            'Patroli Keamanan Sekolah (PKS)',
            'Palang Merah Remaja (PMR)',
            'Ikatan Remaja Masjid (IRMA)',
            'Duta Lingkungan Hidup',
            'Koperasi Siswa',
            'English Club',
            'Korean Club',
            'Japanese Club',
            'Jerman Club',
            'Broadcast',
            'IT Club',
            'Karya Ilmiah',
            'Marching Band',
            'Vocal Grup',
            'Seni Musik Band',
            'Seni Musik Karawitan',
            'Seni Tari',
            'Seni Kriya',
            'Seni Teater',
            'Karate',
            'Pencak Silat',
            'Taekwondo',
            'Boxer',
            'Basket Ball',
            'Volly Ball',
            'Futsal Putra',
            'Futsal Putri',
            'Sepakbola',
            'Badminton',
            'Hockey',
            'FS-HAM',
            'Renang',
            'E-Sport',
            'Atletik',
        ];

        foreach ($items as $name) {
            $coach = $teacherNames[array_rand($teacherNames)];
            $leader = $studentNames[array_rand($studentNames)];
            $founded = rand(2000, 2025);
            $location = $locations[array_rand($locations)];

            Extracurricular::create([
                'name' => $name,
                'coach_name' => $coach,
                'leader_name' => $leader,
                'founded_year' => $founded,
                'location' => $location,
            ]);
        }
    }
}
