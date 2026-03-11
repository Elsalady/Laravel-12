<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::create([
            'nama' => 'Elsa Lady Dia Fatma',
            'nrp' => '3124521025',
            'email' => 'elsaladydiafatma@it.student.pens.ac.id',
            'jurusan' => 'Teknik Informatika',
            'deskripsi' => 'Halo! Saya Elsa, seorang mahasiswi Teknik Informatika di Politeknik Elektronika Negeri Surabaya (PENS). Saat ini saya sedang mendalami pengembangan web menggunakan framework Laravel. Saya memiliki ketertarikan besar dalam membangun antarmuka aplikasi yang interaktif.',
            'foto' => 'Elsadibunga.jpeg'
        ]);
    }
}
