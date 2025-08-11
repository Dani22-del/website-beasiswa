<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('users')->truncate();
        DB::table('users')->insert([  
            [    
                'nama_lengkap' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make('admin'),
                'level_user' => 'Admin',
            ],
           
        ]);
    }
}
