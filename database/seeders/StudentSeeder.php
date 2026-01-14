<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Student::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $students = [
    [
        'nisn' => '0015142931',
        'name' => 'Aghry Adryanto',
        'birth_date' => '2008-04-12',
        'address' => 'Jl. Mawar No. 82',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0081234102',
        'name' => 'Ana Nasrulloh',
        'birth_date' => '2008-11-23',
        'address' => 'Jl. Melati No. 14',
        'gender' => 'Perempuan',
    ],
    [
        'nisn' => '0091827364',
        'name' => 'Aulia Novia Shuandhari',
        'birth_date' => '2009-02-15',
        'address' => 'Jl. Kenanga No. 55',
        'gender' => 'Perempuan',
    ],
    [
        'nisn' => '0083748291',
        'name' => 'Bagja Sastra Atmanagara',
        'birth_date' => '2008-08-30',
        'address' => 'Jl. Anggrek No. 102',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0094758392',
        'name' => 'Dhiyaa\'ali Malik Dzulfiqar',
        'birth_date' => '2009-05-11',
        'address' => 'Jl. Pahlawan No. 33',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0085647382',
        'name' => 'Fahri Firmansyah',
        'birth_date' => '2008-12-05',
        'address' => 'Jl. Merdeka No. 9',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0081928374',
        'name' => 'Ferdiansyah',
        'birth_date' => '2008-03-21',
        'address' => 'Jl. Sudirman No. 71',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0092837465',
        'name' => 'Finsa Angga Ramadhan',
        'birth_date' => '2009-09-08',
        'address' => 'Jl. Ahmad Yani No. 120',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0083920184',
        'name' => 'Galih Adil Darmawan',
        'birth_date' => '2008-06-19',
        'address' => 'Jl. Diponegoro No. 44',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0094839201',
        'name' => 'Gazlan Hazieq El Akbar',
        'birth_date' => '2009-01-25',
        'address' => 'Jl. Gatot Subroto No. 28',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0085948372',
        'name' => 'Haura Salsabil',
        'birth_date' => '2008-10-14',
        'address' => 'Jl. Imam Bonjol No. 95',
        'gender' => 'Perempuan',
    ],
    [
        'nisn' => '0096059483',
        'name' => 'Ibnu Farrel Hermawan',
        'birth_date' => '2009-07-03',
        'address' => 'Jl. Kartini No. 12',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0087160594',
        'name' => 'Jenisa Nurfadillah',
        'birth_date' => '2008-01-18',
        'address' => 'Jl. Cempaka No. 67',
        'gender' => 'Perempuan',
    ],
    [
        'nisn' => '0098271605',
        'name' => 'Kahvi Rizky Hardiansyah',
        'birth_date' => '2009-04-29',
        'address' => 'Jl. Flamboyan No. 150',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0089382716',
        'name' => 'M Gibran Rasyad Bais Sukmana',
        'birth_date' => '2008-09-10',
        'address' => 'Jl. Dahlia No. 8',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0090493827',
        'name' => 'Mochamad Hamby Alfarizi',
        'birth_date' => '2009-12-22',
        'address' => 'Jl. Kamboja No. 41',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0081504938',
        'name' => 'Mochammad Arsy Zulfa Nur Safiq',
        'birth_date' => '2008-05-17',
        'address' => 'Jl. Teratai No. 89',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0092615049',
        'name' => 'Muhamad Fathir Akbarussalam',
        'birth_date' => '2009-08-06',
        'address' => 'Jl. Siliwangi No. 115',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0083726150',
        'name' => 'Muhammad Farel Nugraha',
        'birth_date' => '2008-02-28',
        'address' => 'Jl. Gajah Mada No. 23',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0094837261',
        'name' => 'Muhammad Fasha Pratama',
        'birth_date' => '2009-11-13',
        'address' => 'Jl. Hayam Wuruk No. 76',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0085248372',
        'name' => 'Muhammad Raffa Anugrah Sopa',
        'birth_date' => '2008-07-24',
        'address' => 'Jl. Antasari No. 132',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0096059483',
        'name' => 'Nafis Ikhsan',
        'birth_date' => '2009-03-09',
        'address' => 'Jl. Pattimura No. 56',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0087160594',
        'name' => 'Rafi Rasyad Muhammad',
        'birth_date' => '2008-10-31',
        'address' => 'Jl. Yos Sudarso No. 19',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0098271605',
        'name' => 'Raka Nurdiana',
        'birth_date' => '2009-06-16',
        'address' => 'Jl. Raden Saleh No. 101',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0089382716',
        'name' => 'Regina Afriliani',
        'birth_date' => '2008-01-05',
        'address' => 'Jl. Hasanuddin No. 48',
        'gender' => 'Perempuan',
    ],
    [
        'nisn' => '0090493827',
        'name' => 'Rehan Alfaridzi',
        'birth_date' => '2009-09-27',
        'address' => 'Jl. Juanda No. 85',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0081504938',
        'name' => 'Riki Ruhikmat',
        'birth_date' => '2008-04-14',
        'address' => 'Jl. Thamrin No. 144',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0092615049',
        'name' => 'Rustaman Delvianova',
        'birth_date' => '2009-12-01',
        'address' => 'Jl. Asia Afrika No. 37',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0083726150',
        'name' => 'Salman Rohiman',
        'birth_date' => '2008-08-19',
        'address' => 'Jl. Braga No. 92',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0094837261',
        'name' => 'Septian Ramadhan',
        'birth_date' => '2009-05-04',
        'address' => 'Jl. Cihampelas No. 21',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0085948372',
        'name' => 'Shabrina Naffisah Ayyasy',
        'birth_date' => '2008-11-20',
        'address' => 'Jl. Dago No. 110',
        'gender' => 'Perempuan',
    ],
    [
        'nisn' => '0096059483',
        'name' => 'Shela Pitriani',
        'birth_date' => '2009-02-08',
        'address' => 'Jl. Riau No. 64',
        'gender' => 'Perempuan',
    ],
    [
        'nisn' => '0087160594',
        'name' => 'Shelly Muthia Azzahra',
        'birth_date' => '2008-06-25',
        'address' => 'Jl. Sunda No. 17',
        'gender' => 'Perempuan',
    ],
    [
        'nisn' => '0098271605',
        'name' => 'Tristan Malika Zulkifli',
        'birth_date' => '2009-10-12',
        'address' => 'Jl. Jawa No. 128',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0089382716',
        'name' => 'Zaki Alghani Rachman',
        'birth_date' => '2008-03-30',
        'address' => 'Jl. Sumatera No. 5',
        'gender' => 'Laki-laki',
    ],
    [
        'nisn' => '0090493827',
        'name' => 'Zefi Nurfadilah',
        'birth_date' => '2009-07-15',
        'address' => 'Jl. Kalimantan No. 73',
        'gender' => 'Laki-laki',
    ],
];
        foreach ($students as $student) {
            Student::create($student);
        }
    }
}
