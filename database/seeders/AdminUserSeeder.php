<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Kepala Desa',
            'email' => 'kepaladesa@desa.id',
            'password' => Hash::make('kepaladesa123'),
            'role' => 'kepala_desa',
        ]);
    }
}
