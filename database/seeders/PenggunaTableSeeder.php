<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pengguna;
use DB;
use Illuminate\Support\Facades\Hash;

class PenggunaTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pengguna')->truncate();
        DB::table('pengguna')->insert([  
            [    
                'nama_lengkap' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make('admin'),
                'level_user' => 'Admin',
            ],
           
        ]);
    }
}
