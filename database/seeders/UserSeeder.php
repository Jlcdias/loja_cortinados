<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Administrador',
            'email' => 'admin@casacortina.pt',
            'password' => Hash::make('admin123'),
            'isAdmin' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Maria Silva',
            'email' => 'cliente@casacortina.pt',
            'password' => Hash::make('cliente123'),
            'isAdmin' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
