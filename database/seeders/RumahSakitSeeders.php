<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RumahSakitSeeder extends Seeder {
    public function run(): void {
        DB::table('rumah_sakit')->insert([
            ['nama_rumah_sakit'=>'RS Sehat Selalu','alamat'=>'Jl. Merdeka 1','email'=>'rs1@mail.com','telepon'=>'0211111'],
            ['nama_rumah_sakit'=>'RS Aman Sentosa','alamat'=>'Jl. Mawar 2','email'=>'rs2@mail.com','telepon'=>'0212222'],
        ]);
    }
}
