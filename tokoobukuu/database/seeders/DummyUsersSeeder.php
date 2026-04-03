<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
   {

    User::create([
        'name' => 'admin',
        'password' => bcrypt('password'),
        'email' => 'admin@gmail.com',
        'role' => 'admin'
    ]);
    User::create([
        'name' => 'kasir',
        'password' => bcrypt('password'),
        'email' => 'kasir@gmail.com',
        'role' => 'kasir'
    ]);
    User::create([
        'name' => 'owner',
        'password' => bcrypt('password'),
        'email' => 'owner@gmail.com',
        'role' => 'owner'
    ]);

    }
}
