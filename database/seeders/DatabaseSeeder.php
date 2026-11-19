<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Super Admin',
                'email' => 'admin@itsupport.test',
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => 'PIC Kategori Masalah',
                'email' => 'kategori@itsupport.test',
                'role' => User::ROLE_KATEGORI,
            ],
            [
                'name' => 'PIC Teknisi Support',
                'email' => 'teknisi@itsupport.test',
                'role' => User::ROLE_TEKNISI,
            ],
            [
                'name' => 'PIC Knowledge Base',
                'email' => 'kb@itsupport.test',
                'role' => User::ROLE_KB,
            ],
            [
                'name' => 'User Umum',
                'email' => 'user@itsupport.test',
                'role' => User::ROLE_USER,
            ],
        ];

        foreach ($accounts as $acc) {
            User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'password' => Hash::make('password'),
                    'role' => $acc['role'],
                ]
            );
        }

        if (class_exists(TeknisiSeeder::class)) {
            $this->call(TeknisiSeeder::class);
        }
    }
}