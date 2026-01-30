<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'nom'=>'admin',
            'prenom'=>'null',
            'email'=>'admin@freelancer.com',
            'password'=>Hash::make('admin@freelancer123'),
            'role'=>'admin',
            'photo'=>'null',
            'bio'=>'null',
            'competence'=>'null',
            'experience'=>'null',
            'telephone'=>'null',
            'adresse'=>'null',
        ]);
    }
}
