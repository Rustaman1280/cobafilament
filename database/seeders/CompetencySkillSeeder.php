<?php

namespace Database\Seeders;

use App\Models\CompetencySkill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompetencySkillSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        CompetencySkill::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $skills = [
            ['code' => 'AKL', 'name' => 'Akuntansi dan Keuangan Lembaga'],
            ['code' => 'OTP', 'name' => 'Otomatisasi Tata Kelola Perkantoran'],
            ['code' => 'BDP', 'name' => 'Bisnis Daring dan Pemasaran'],
            ['code' => 'MTM', 'name' => 'Multimedia'],
            ['code' => 'TKJ', 'name' => 'Teknik Komputer dan Jaringan'],
            ['code' => 'TKF', 'name' => 'Farmasi dan Komunitas Klinis'],
            ['code' => 'TLM', 'name' => 'Teknologi Laboratorium Medik'],
            ['code' => 'PPL', 'name' => 'Pengembangan Perangkat Lunak'],
            ['code' => 'MLG', 'name' => 'Manajemen Logistik'],
            ['code' => 'TET', 'name' => 'Teknik Energi Terbarukan'],
        ];

        foreach ($skills as $skill) {
            CompetencySkill::create($skill);
        }
    }
}
